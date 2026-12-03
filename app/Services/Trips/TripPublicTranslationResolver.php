<?php

namespace App\Services\Trips;

use App\Models\Trip;
use App\Services\Settings\SettingsService;

final class TripPublicTranslationResolver
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly TripTranslationContentRenderer $renderer,
    ) {}

    /** @return array{requested_locale:?string,locale:string,fallback_locale:?string} */
    public function requestMeta(mixed $requestedLocale): array
    {
        $rawLocale = is_string($requestedLocale) && trim($requestedLocale) !== ''
            ? strtolower(trim($requestedLocale))
            : null;
        $enabled = array_values(array_unique(array_merge(['en'], array_map('strtolower', $this->settings->list('frontend_languages')))));
        $locale = $rawLocale !== null && in_array($rawLocale, $enabled, true) ? $rawLocale : 'en';

        return [
            'requested_locale' => $rawLocale,
            'locale' => $locale,
            'fallback_locale' => $rawLocale !== null && $rawLocale !== $locale ? 'en' : null,
        ];
    }

    /**
     * @return array{requested_locale:?string,locale:string,fallback_locale:?string,title:?string,subtitle:?string,summary:?string,description_html:?string,region:?string}
     */
    public function resolve(Trip $trip, mixed $requestedLocale): array
    {
        $requestMeta = $this->requestMeta($requestedLocale);
        $rawLocale = $requestMeta['requested_locale'];
        $trip->loadMissing('translations');
        $candidate = $requestMeta['locale'];
        $translation = $candidate === 'en' ? null : $trip->translations->firstWhere('locale', $candidate);
        $locale = $translation === null ? 'en' : $candidate;
        $fallbackLocale = $locale === 'en' && $rawLocale !== null && $rawLocale !== 'en' ? 'en' : null;
        $sourceContent = TripContentData::forTrip($trip);
        $content = $this->content($sourceContent, $translation?->content_data ?? []);
        $title = $this->value($translation?->title, $trip->title);

        return [
            'requested_locale' => $rawLocale,
            'locale' => $locale,
            'fallback_locale' => $fallbackLocale,
            'title' => $title,
            'subtitle' => $this->value($translation?->subtitle, $trip->subtitle),
            'summary' => $this->value($translation?->summary, $trip->summary),
            'description_html' => $translation === null
                ? $trip->description
                : $this->renderer->render($content, $locale, (string) $title),
            'region' => $trip->region,
        ];
    }

    private function value(?string $translated, ?string $source): ?string
    {
        return filled($translated) ? $translated : $source;
    }

    /** @param array<string,mixed> $source @param array<string,mixed> $translated @return array<string,mixed> */
    private function content(array $source, array $translated): array
    {
        $content = $source;
        foreach (['overview', 'itinerary', 'comfort_car', 'included_items', 'not_included_items'] as $field) {
            if (filled($translated[$field] ?? null)) {
                $content[$field] = $translated[$field];
            }
        }
        return $content;
    }
}
