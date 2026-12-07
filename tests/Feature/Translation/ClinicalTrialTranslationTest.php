<?php

declare(strict_types=1);

namespace Tests\Feature\Translation;

use App\Models\ClinicalTrials\ClinicalTrial;
use App\Models\ClinicalTrials\ClinicalTrialCondition;
use App\Models\User;
use App\Services\Translation\Translator;
use App\Services\Translation\TrialTranslations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Fakes\FakeTranslator;
use Tests\TestCase;

final class ClinicalTrialTranslationTest extends TestCase
{
    use RefreshDatabase;

    private FakeTranslator $translator;

    private User $user;

    private ClinicalTrial $trial;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['translation.enabled' => true, 'translation.max_chars' => 20000, 'translation.per_user_per_hour' => 30]);
        $this->bindTranslator(new FakeTranslator('en'));
        $this->seedAccessControl();
        $this->user = $this->userWithRole();
        $this->trial = ClinicalTrial::factory()->create([
            'nct_id' => 'NCT01234567',
            'brief_title' => 'Aspirin after surgery',
            'official_title' => 'Aspirin After Hip Surgery: a Randomized Trial',
            'brief_summary' => 'Does aspirin prevent clots?',
            'eligibility_criteria' => 'Adults over 18.',
        ]);
        ClinicalTrialCondition::factory()->for($this->trial, 'trial')->create(['condition' => 'Thrombosis']);
    }

    public function test_a_study_is_translated_once_and_then_read_from_storage(): void
    {
        $this->actingAsApiUser($this->user)->getJson($this->url('pt_BR'))->assertNotFound();

        $this->postJson($this->url('pt_BR'))
            ->assertCreated()
            ->assertJsonPath('data.locale', 'pt_BR')
            ->assertJsonPath('data.source_language', 'en')
            ->assertJsonPath('data.same_language', false)
            ->assertJsonPath('data.translator', 'fake')
            ->assertJsonPath('data.fields.brief_title', '[pt_BR] Aspirin after surgery')
            ->assertJsonPath('data.fields.eligibility_criteria', '[pt_BR] Adults over 18.')
            ->assertJsonPath('data.fields.conditions.0', '[pt_BR] Thrombosis');

        $this->getJson($this->url('pt_BR'))->assertOk()->assertJsonPath('data.fields.brief_summary', '[pt_BR] Does aspirin prevent clots?');
        $this->postJson($this->url('pt_BR'))->assertOk();

        $this->assertCount(1, $this->translator->calls);
        $this->assertDatabaseCount('clinical_trial_translations', 1);
        $this->assertSame('Aspirin after surgery', $this->trial->fresh()->brief_title); // the original is kept
    }

    public function test_text_already_in_the_reader_language_is_not_stored_twice(): void
    {
        $this->actingAsApiUser($this->user)->postJson($this->url('en'))
            ->assertCreated()
            ->assertJsonPath('data.same_language', true)
            ->assertJsonPath('data.fields', null);
    }

    public function test_a_changed_study_is_translated_again(): void
    {
        $this->actingAsApiUser($this->user)->postJson($this->url('es'))->assertCreated();
        $this->trial->update(['brief_summary' => 'Does aspirin prevent clots after surgery?']);

        $this->getJson($this->url('es'))->assertNotFound();
        $this->postJson($this->url('es'))->assertOk()
            ->assertJsonPath('data.fields.brief_summary', '[es] Does aspirin prevent clots after surgery?');

        $this->assertCount(2, $this->translator->calls);
        $this->assertDatabaseCount('clinical_trial_translations', 1);
    }

    public function test_an_official_title_equal_to_the_title_is_sent_once_and_long_criteria_are_cut(): void
    {
        config(['translation.max_chars' => 60]);
        $this->trial->update(['official_title' => 'Aspirin after surgery', 'eligibility_criteria' => str_repeat('x', 500)]);

        $this->actingAsApiUser($this->user)->postJson($this->url('ja'))->assertCreated();

        $texts = $this->translator->calls[0]['texts'];
        $this->assertSame(60, array_sum(array_map(mb_strlen(...), $texts)));
        $this->assertNotContains('Aspirin After Hip Surgery: a Randomized Trial', $texts);
        $this->assertSame(1, count(array_keys($texts, 'Aspirin after surgery', true)));
    }

    public function test_translation_turned_off_answers_503(): void
    {
        config(['translation.enabled' => false]);

        $this->actingAsApiUser($this->user)->postJson($this->url('ko'))
            ->assertStatus(503)->assertJsonPath('message', __('errors.translation.off'));
        $this->assertSame([], $this->translator->calls);
    }

    public function test_a_failing_translator_answers_503_and_stores_nothing(): void
    {
        $failing = new FakeTranslator;
        $failing->fail = true;
        $this->bindTranslator($failing);

        $this->actingAsApiUser($this->user)->postJson($this->url('ko'))
            ->assertStatus(503)->assertJsonPath('message', __('errors.translation.failed'));
        $this->assertDatabaseCount('clinical_trial_translations', 0);
    }

    public function test_unknown_studies_and_languages_are_not_found_and_guests_are_refused(): void
    {
        $this->getJson($this->url('pt_BR'))->assertUnauthorized();

        $this->actingAsApiUser($this->user);
        $this->postJson('/api/trials/clinicaltrials_gov/NCT09999999/translations/pt_BR')->assertNotFound();
        $this->postJson($this->url('xx'))->assertNotFound();
        $this->assertSame([], $this->translator->calls);
    }

    public function test_new_translations_are_limited_per_user_per_hour(): void
    {
        config(['translation.per_user_per_hour' => 1]);

        $this->actingAsApiUser($this->user)->postJson($this->url('es'))->assertCreated();
        $this->postJson($this->url('ja'))->assertTooManyRequests();
    }

    public function test_the_study_says_whether_it_can_be_translated(): void
    {
        $this->actingAsApiUser($this->user)->getJson('/api/trials/nct01234567')->assertJsonPath('data.translatable', true);
    }

    private function bindTranslator(FakeTranslator $translator): void
    {
        $this->translator = $translator;
        $this->app->instance(Translator::class, $translator);
        $this->app->forgetInstance(TrialTranslations::class);
    }

    private function url(string $locale): string
    {
        return "/api/trials/clinicaltrials_gov/NCT01234567/translations/{$locale}";
    }
}
