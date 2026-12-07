<?php

declare(strict_types=1);

namespace Tests\Feature\Digests;

use App\Enums\DigestStatus;
use App\Enums\TrialChangeType;
use App\Jobs\GenerateDigestJob;
use App\Models\Alert;
use App\Models\AlertMatch;
use App\Models\ChangeSummary;
use App\Models\ClinicalTrials\ClinicalTrial;
use App\Models\ClinicalTrials\ClinicalTrialChange;
use App\Models\Digest;
use App\Models\Plan;
use App\Models\Team;
use App\Models\User;
use App\Notifications\AiDigestNotification;
use App\Services\Ai\AiProvider;
use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Sleep;
use Tests\Fakes\FakeAiProvider;
use Tests\TestCase;

/**
 * AI digests are generated only when a user asks for one (acceptance: "the AI runs when I
 * press the button, and an edition already made is not paid for again").
 */
final class DigestRequestTest extends TestCase
{
    use RefreshDatabase;

    private FakeAiProvider $ai;

    private User $subscriber;

    private ClinicalTrial $trial;

    private ClinicalTrialChange $change;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Sleep::fake();
        RateLimiter::clear('digest-requests');
        $this->seedAccessControl();

        // Wednesday: the weekly window is Monday 16 to Sunday 22 November 2026.
        $this->travelTo(CarbonImmutable::parse('2026-11-25 08:00:00'));

        $this->ai = new FakeAiProvider;
        $this->app->instance(AiProvider::class, $this->ai);

        $this->subscriber = $this->userWithRole();
        $this->subscribeTo($this->subscriber, Plan::PRO_AI);

        $this->trial = ClinicalTrial::factory()->create([
            'nct_id' => 'NCT01234567',
            'brief_title' => 'Asthma study',
            'overall_status' => 'RECRUITING',
            'last_update_post_date' => '2026-11-17',
        ]);
        $this->change = $this->trial->trialChanges()->create([
            'type' => TrialChangeType::StatusChanged,
            'previous_status' => 'NOT_YET_RECRUITING',
            'new_status' => 'RECRUITING',
            'fingerprint' => str_repeat('b', 64),
            'details' => [['field' => 'overall_status', 'before' => 'NOT_YET_RECRUITING', 'after' => 'RECRUITING']],
        ]);
        $this->change->forceFill(['created_at' => '2026-11-18 10:00:00'])->save();
    }

    public function test_asking_queues_the_last_window_once_and_a_repeat_reuses_it(): void
    {
        Queue::fake();
        $alert = $this->alertFor($this->subscriber);

        $first = $this->actingAsApiUser($this->subscriber)->postJson("/api/alerts/{$alert->id}/digests")
            ->assertAccepted()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.alert_id', $alert->id)
            ->assertJsonPath('data.period_start', '2026-11-16')
            ->assertJsonPath('data.period_end', '2026-11-22');
        $this->postJson("/api/alerts/{$alert->id}/digests")->assertAccepted()->assertJsonPath('data.id', $first->json('data.id'));

        $this->assertSame(1, Digest::count());
        // The job is unique per alert and window: the second request does not queue it again.
        Queue::assertPushed(GenerateDigestJob::class, 1);
        Queue::assertPushed(GenerateDigestJob::class, fn (GenerateDigestJob $job): bool => $job->alertId === $alert->id
            && $job->periodStart === '2026-11-16T00:00:00+00:00' && $job->periodEnd === '2026-11-23T00:00:00+00:00');
        $this->assertSame([], $this->ai->requests);
    }

    public function test_the_requested_digest_is_generated_shown_and_emailed_without_paying_twice(): void
    {
        $alert = $this->alertFor($this->subscriber);

        // The sync queue runs the job inside the request.
        $digestId = $this->actingAsApiUser($this->subscriber)->postJson("/api/alerts/{$alert->id}/digests")
            ->assertOk()
            ->assertJsonPath('data.status', 'generated')
            ->json('data.id');

        $this->getJson("/api/digests/{$digestId}")->assertOk()->assertJsonPath('data.content.items.0.nct_id', 'NCT01234567');
        Notification::assertSentToTimes($this->subscriber, AiDigestNotification::class, 1);
        $this->assertCount(1, $this->ai->requests);

        $this->postJson("/api/alerts/{$alert->id}/digests")->assertOk()->assertJsonPath('data.id', $digestId);

        $this->assertCount(1, $this->ai->requests);
        Notification::assertSentToTimes($this->subscriber, AiDigestNotification::class, 1);
    }

    public function test_another_user_asking_for_the_same_change_reuses_its_summary(): void
    {
        $other = $this->userWithRole();
        $this->subscribeTo($other, Plan::PRO_AI);
        $mine = $this->alertFor($this->subscriber);
        $theirs = $this->alertFor($other);

        $this->actingAsApiUser($this->subscriber)->postJson("/api/alerts/{$mine->id}/digests")->assertOk();
        $this->actingAsApiUser($other)->postJson("/api/alerts/{$theirs->id}/digests")->assertOk();

        $this->assertCount(1, $this->ai->requests);
        $this->assertSame(1, ChangeSummary::count());
        $this->assertSame(1, Digest::query()->where('alert_id', $theirs->id)->sole()->metrics['cache_hits']);
    }

    public function test_a_window_without_updates_is_empty_and_calls_no_provider(): void
    {
        $alert = $this->alertFor($this->subscriber, withMatch: false);

        $this->actingAsApiUser($this->subscriber)->postJson("/api/alerts/{$alert->id}/digests")
            ->assertOk()
            ->assertJsonPath('data.status', DigestStatus::Empty->value);

        $this->assertSame([], $this->ai->requests);
        Notification::assertNothingSent();
    }

    public function test_daily_alerts_ask_for_yesterday(): void
    {
        Queue::fake();
        $alert = $this->alertFor($this->subscriber, attributes: ['ai_digest_frequency' => 'daily']);

        $this->actingAsApiUser($this->subscriber)->postJson("/api/alerts/{$alert->id}/digests")
            ->assertAccepted()
            ->assertJsonPath('data.period_start', '2026-11-24')
            ->assertJsonPath('data.period_end', '2026-11-24');
    }

    public function test_a_team_member_asks_for_the_team_digest(): void
    {
        Queue::fake();
        $owner = $this->userWithRole();
        $this->subscribeTo($owner, Plan::TEAM_AI);
        $team = new Team(['name' => 'Oncology']);
        $team->owner()->associate($owner)->save();
        $team->memberships()->create(['user_id' => $owner->id, 'role' => 'owner']);
        $member = $this->userWithRole();
        $team->memberships()->create(['user_id' => $member->id, 'role' => 'member']);
        $alert = $this->alertFor($owner, attributes: ['team_id' => $team->id]);

        $this->actingAsApiUser($member)->postJson("/api/alerts/{$alert->id}/digests")->assertAccepted()->assertJsonPath('data.team_id', $team->id);
        $this->actingAsApiUser($this->userWithRole())->postJson("/api/alerts/{$alert->id}/digests")->assertForbidden();
    }

    public function test_requests_are_refused_without_access_entitlement_or_an_ai_alert(): void
    {
        Queue::fake();
        $alert = $this->alertFor($this->subscriber);

        $this->postJson("/api/alerts/{$alert->id}/digests")->assertUnauthorized();
        $this->actingAsApiUser($this->userWithRole())->postJson("/api/alerts/{$alert->id}/digests")->assertForbidden();
        $this->actingAsApiUser($this->subscriber)->postJson('/api/alerts/999999/digests')->assertNotFound();

        $free = $this->userWithRole();
        $freeAlert = $this->alertFor($free);
        $this->actingAsApiUser($free)->postJson("/api/alerts/{$freeAlert->id}/digests")->assertStatus(402);

        $alert->update(['ai_digest_enabled' => false]);
        $this->actingAsApiUser($this->subscriber)->postJson("/api/alerts/{$alert->id}/digests")
            ->assertUnprocessable()
            ->assertJsonPath('message', trans('errors.digests.ai_off'));

        $alert->update(['ai_digest_enabled' => true, 'is_active' => false]);
        $this->postJson("/api/alerts/{$alert->id}/digests")->assertUnprocessable();

        $this->assertSame(0, Digest::count());
        Queue::assertNothingPushed();
    }

    public function test_requests_are_rate_limited_per_user(): void
    {
        Queue::fake();
        $alert = $this->alertFor($this->subscriber);
        $this->actingAsApiUser($this->subscriber);

        for ($i = 0; $i < 20; $i++) {
            $this->postJson("/api/alerts/{$alert->id}/digests")->assertAccepted();
        }

        $this->postJson("/api/alerts/{$alert->id}/digests")->assertTooManyRequests();
    }

    public function test_ai_digests_are_no_longer_scheduled(): void
    {
        $commands = collect($this->app->make(Schedule::class)->events())
            ->map(fn (Event $event): string => (string) $event->command);

        $this->assertFalse($commands->contains(fn (string $command): bool => str_contains($command, 'digests:dispatch')));
        // The basic email digests keep their schedule.
        $this->assertTrue($commands->contains(fn (string $command): bool => str_contains($command, 'alerts:send-digests daily')));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function alertFor(User $user, array $attributes = [], bool $withMatch = true): Alert
    {
        $alert = Alert::factory()->for($user)->create([
            'criteria' => ['condition' => 'asthma'],
            'ai_digest_enabled' => true,
            'ai_digest_frequency' => 'weekly',
            'ai_digest_language' => 'en',
            'created_at' => '2026-11-01 00:00:00',
            ...$attributes,
        ]);

        if ($withMatch) {
            AlertMatch::query()->create([
                'alert_id' => $alert->id,
                'clinical_trial_id' => $this->trial->id,
                'clinical_trial_change_id' => $this->change->id,
                'reason' => 'status_change',
            ]);
        }

        return $alert;
    }
}
