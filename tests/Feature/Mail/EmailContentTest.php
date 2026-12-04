<?php

declare(strict_types=1);

namespace Tests\Feature\Mail;

use App\Enums\Locale;
use App\Models\Alert;
use App\Models\AlertMatch;
use App\Models\ClinicalTrials\ClinicalTrial;
use App\Models\ClinicalTrials\ClinicalTrialChange;
use App\Models\Team;
use App\Models\User;
use App\Notifications\AlertMatchesNotification;
use App\Notifications\TeamInvitationNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

/**
 * Sends each email through the real mail channel (the array mailer) in every language and
 * reads the message: subject, body lines, links, and the mail template's own text.
 */
final class EmailContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedAccessControl();
        config(['app.frontend_url' => 'https://app.example.test']);
    }

    /**
     * @return array<string, array{Locale}>
     */
    public static function locales(): array
    {
        $locales = [];

        foreach (Locale::cases() as $locale) {
            $locales[$locale->value] = [$locale];
        }

        return $locales;
    }

    #[DataProvider('locales')]
    public function test_the_alert_email_lists_each_update_in_the_recipients_language(Locale $locale): void
    {
        $user = $this->userWithRole(attributes: ['locale' => $locale]);
        $alert = Alert::factory()->for($user)->create(['name' => 'Asthma in Brazil']);
        $code = $locale->value;

        $statusChange = new AlertMatch(['reason' => 'status_change']);
        $statusChange->setRelation('trial', ClinicalTrial::factory()->make(['nct_id' => 'NCT00000001', 'brief_title' => 'Inhaled drug for asthma']));
        $statusChange->setRelation('change', new ClinicalTrialChange(['previous_status' => 'NOT_YET_RECRUITING', 'new_status' => 'RECRUITING']));
        $newStudy = new AlertMatch(['reason' => 'new_study']);
        $newStudy->setRelation('trial', ClinicalTrial::factory()->make(['nct_id' => 'NCT00000002', 'brief_title' => 'Asthma & exercise']));
        $removed = new AlertMatch(['reason' => 'updated_study']);
        $removed->setRelation('trial', null);

        $email = $this->send($user, new AlertMatchesNotification($alert, collect([$statusChange, $newStudy, $removed]), 4));
        $text = (string) $email->getTextBody();

        $this->assertSame(trans_choice('mail.alert_matches.subject', 4, ['count' => 4, 'name' => 'Asthma in Brazil'], $code), $email->getSubject());
        $this->assertSame($user->email, $email->getTo()[0]->getAddress());
        $this->assertBodyContains($text, [
            __('mail.alert_matches.greeting', ['name' => 'Asthma in Brazil'], $code),
            trans_choice('mail.alert_matches.intro', 4, ['count' => 4], $code),
            '['.__('mail.alert_matches.reason.status_change', [], $code).'] NCT00000001: Inhaled drug for asthma (NOT_YET_RECRUITING → RECRUITING)',
            '['.__('mail.alert_matches.reason.new_study', [], $code).'] NCT00000002: Asthma & exercise',
            '['.__('mail.alert_matches.reason.updated_study', [], $code).'] '.__('mail.alert_matches.study_removed', [], $code),
            __('mail.alert_matches.more', ['count' => 1], $code),
            __('mail.alert_matches.action', [], $code),
            "https://app.example.test/alerts/{$alert->id}",
            __('mail.notice', [], $code),
        ]);
        $this->assertTemplateIsTranslated($text, $locale);
        $this->assertStringContainsString('NCT00000002: Asthma &amp; exercise', (string) $email->getHtmlBody());
    }

    #[DataProvider('locales')]
    public function test_the_team_invitation_email_names_the_team_and_the_inviter(Locale $locale): void
    {
        $owner = $this->userWithRole(attributes: ['name' => 'Dana Owner']);
        $team = new Team(['name' => 'Oncology']);
        $team->owner()->associate($owner)->save();
        $invited = $this->userWithRole(attributes: ['locale' => $locale]);
        $code = $locale->value;

        $email = $this->send($invited, new TeamInvitationNotification($team, $owner));
        $text = (string) $email->getTextBody();

        $this->assertSame(__('mail.team_invitation.subject', ['team' => 'Oncology'], $code), $email->getSubject());
        $this->assertBodyContains($text, [
            __('mail.team_invitation.intro', ['inviter' => 'Dana Owner', 'team' => 'Oncology'], $code),
            __('mail.team_invitation.body', [], $code),
            __('mail.team_invitation.action', [], $code),
            'https://app.example.test/teams',
        ]);
        $this->assertTemplateIsTranslated($text, $locale);
    }

    #[DataProvider('locales')]
    public function test_the_password_reset_email_links_to_the_web_app(Locale $locale): void
    {
        $user = $this->userWithRole(attributes: ['email' => 'reset@example.com', 'locale' => $locale]);
        $code = $locale->value;

        $email = $this->send($user, new ResetPassword('reset-token'));
        $text = (string) $email->getTextBody();

        $this->assertSame(__('Reset your password', [], $code), $email->getSubject());
        $this->assertBodyContains($text, [
            __('You are receiving this email because we received a password reset request for your account.', [], $code),
            __('Reset Password', [], $code),
            'https://app.example.test/reset-password?token=reset-token&email=reset%40example.com',
            __('This password reset link will expire in :count minutes.', ['count' => config('auth.passwords.users.expire')], $code),
            __('If you did not request a password reset, no further action is required.', [], $code),
        ]);
        $this->assertTemplateIsTranslated($text, $locale);
    }

    #[DataProvider('locales')]
    public function test_the_verification_email_carries_a_signed_link(Locale $locale): void
    {
        $user = $this->userWithRole(attributes: ['email_verified_at' => null, 'locale' => $locale]);
        $code = $locale->value;

        $email = $this->send($user, new VerifyEmail);
        $text = (string) $email->getTextBody();

        $this->assertSame(__('Verify your email address', [], $code), $email->getSubject());
        $this->assertBodyContains($text, [
            __('Please click the button below to verify your email address.', [], $code),
            __('Verify Email Address', [], $code),
            __('If you did not create an account, no further action is required.', [], $code),
        ]);
        $this->assertMatchesRegularExpression('#/api/auth/verify-email/'.$user->id.'/'.sha1($user->email).'\?expires=\d+&signature=[0-9a-f]{64}#', $text);
        $this->assertTemplateIsTranslated($text, $locale);
    }

    private function send(User $user, Notification $notification): Email
    {
        $user->notifyNow($notification);
        $messages = $this->app['mail.manager']->mailer()->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);
        $email = $messages->first()->getOriginalMessage();
        $this->assertInstanceOf(Email::class, $email);

        return $email;
    }

    /**
     * @param  list<string>  $expected
     */
    private function assertBodyContains(string $body, array $expected): void
    {
        foreach ($expected as $line) {
            $this->assertStringContainsString($line, $body);
        }

        // A missing translation would print its key.
        $this->assertDoesNotMatchRegularExpression('/\bmail\.[a-z_]+\./', $body);
    }

    private function assertTemplateIsTranslated(string $body, Locale $locale): void
    {
        $code = $locale->value;
        $this->assertStringContainsString(__('All rights reserved.', [], $code), $body);
        $this->assertStringContainsString(__('Regards,', [], $code), $body);

        // Japanese keeps "All rights reserved." in English, as Japanese sites usually do.
        if ($locale !== Locale::English) {
            $this->assertStringNotContainsString('Regards,', $body);
            $this->assertStringNotContainsString("If you're having trouble clicking", $body);
        }
    }
}
