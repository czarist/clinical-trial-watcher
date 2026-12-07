<?php

declare(strict_types=1);

namespace App\Services\Translation;

use App\Enums\Locale;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;

/**
 * Translates through a LibreTranslate server (POST /translate with a list of texts).
 */
final readonly class LibreTranslateTranslator implements Translator
{
    public function __construct(
        private HttpFactory $http,
        private string $url,
        private ?string $apiKey,
        private int $timeoutSeconds,
    ) {}

    #[\Override]
    public function translate(array $texts, Locale $target): TranslationResult
    {
        if ($texts === []) {
            return new TranslationResult([], null);
        }

        try {
            $response = $this->http->timeout($this->timeoutSeconds)->acceptJson()->post(rtrim($this->url, '/').'/translate', array_filter([
                'q' => array_values($texts),
                'source' => 'auto',
                'target' => self::code($target),
                'format' => 'text',
                'api_key' => $this->apiKey,
            ], static fn (mixed $value): bool => $value !== null && $value !== ''));
        } catch (ConnectionException $exception) {
            throw new TranslationFailed('The translation service could not be reached: '.$exception->getMessage(), 0, $exception);
        }

        if (! $response->successful()) {
            throw new TranslationFailed("The translation service answered HTTP {$response->status()}: ".mb_substr((string) $response->json('error', $response->body()), 0, 200));
        }

        $translated = $response->json('translatedText');
        if (! is_array($translated) || count($translated) !== count($texts)) {
            throw new TranslationFailed('The translation service returned an unexpected response.');
        }

        $detected = $response->json('detectedLanguage.0.language') ?? $response->json('detectedLanguage.language');

        return new TranslationResult(
            array_map('strval', array_values($translated)),
            is_string($detected) && $detected !== '' ? $detected : null,
        );
    }

    #[\Override]
    public function name(): string
    {
        return 'LibreTranslate';
    }

    /** LibreTranslate language codes ("zt" is Traditional Chinese). */
    public static function code(Locale $locale): string
    {
        return match ($locale) {
            Locale::English => 'en',
            Locale::BrazilianPortuguese => 'pt',
            Locale::Spanish => 'es',
            Locale::SimplifiedChinese => 'zh',
            Locale::TraditionalChinese => 'zt',
            Locale::Japanese => 'ja',
            Locale::Korean => 'ko',
        };
    }
}
