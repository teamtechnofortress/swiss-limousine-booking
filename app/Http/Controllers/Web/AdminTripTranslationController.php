<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Services\Settings\SettingsService;
use App\Services\Trips\TripContentData;
use App\Services\Trips\TripTranslationContentRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

final class AdminTripTranslationController extends Controller
{
    private const LANGUAGES = ['en' => 'English', 'de' => 'German', 'fr' => 'French', 'it' => 'Italian', 'es' => 'Spanish'];

    public function __construct(private readonly SettingsService $settings, private readonly TripTranslationContentRenderer $renderer) {}

    public function edit(Trip $trip): View
    {
        $languages = $this->languages();
        $source = $this->source($trip);
        $translations = $trip->translations()->whereIn('locale', array_keys($languages))->get()->keyBy('locale');

        return view('admin.trips.translations', compact('trip', 'languages', 'source', 'translations'));
    }

    public function update(Trip $trip, Request $request): RedirectResponse
    {
        $languages = $this->languages();
        $input = $request->input('translations', []);
        abort_unless(is_array($input), 422);

        DB::transaction(function () use ($trip, $languages, $input): void {
            $source = $this->source($trip);
            foreach (array_keys($languages) as $locale) {
                if ($locale === 'en') continue;
                $values = is_array($input[$locale] ?? null) ? $input[$locale] : [];
                $values = Validator::make($values, [
                    'title' => ['nullable', 'string', 'max:180'], 'subtitle' => ['nullable', 'string', 'max:255'], 'summary' => ['nullable', 'string', 'max:300'], 'meta_title' => ['nullable', 'string', 'max:255'], 'meta_description' => ['nullable', 'string', 'max:160'],
                    'overview' => ['nullable', 'string', 'max:5000'],
                    'itinerary' => ['nullable', 'string', 'max:10000'], 'comfort_car' => ['nullable', 'string', 'max:255'], 'included_items' => ['nullable', 'string', 'max:5000'], 'not_included_items' => ['nullable', 'string', 'max:5000'],
                ])->validate();
                $content = $this->contentFromInput($source['content_data'], $values);
                $hasContent = collect(['title', 'subtitle', 'summary', 'meta_title', 'meta_description', 'overview', 'itinerary', 'comfort_car', 'included_items', 'not_included_items'])
                    ->contains(fn (string $field): bool => trim((string) ($values[$field] ?? '')) !== '');
                $translation = $trip->translations()->where('locale', $locale)->first();
                if (! $hasContent) { $translation?->delete(); continue; }
                $trip->translations()->updateOrCreate(['locale' => $locale], [
                    'title' => trim((string) ($values['title'] ?? '')) ?: null,
                    'subtitle' => trim((string) ($values['subtitle'] ?? '')) ?: null,
                    'summary' => trim((string) ($values['summary'] ?? '')) ?: null,
                    'meta_title' => trim((string) ($values['meta_title'] ?? '')) ?: null,
                    'meta_description' => trim((string) ($values['meta_description'] ?? '')) ?: null,
                    'content_data' => $content,
                    'description_html' => $this->renderer->render($content, $locale, trim((string) ($values['title'] ?? '')) ?: (string) $trip->title),
                ]);
            }
        });

        return back()->with('status', 'Trip translations saved.');
    }

    /** @return array<string, string> */
    private function languages(): array
    {
        $enabled = array_values(array_unique(array_merge(['en'], $this->settings->list('frontend_languages'))));
        return array_filter(self::LANGUAGES, fn (string $code): bool => in_array($code, $enabled, true), ARRAY_FILTER_USE_KEY);
    }

    /** @return array{title:string,subtitle:?string,summary:string,meta_title:?string,meta_description:?string,content_data:array<string,mixed>} */
    private function source(Trip $trip): array
    {
        return ['title' => $trip->title, 'subtitle' => $trip->subtitle, 'summary' => $trip->summary, 'meta_title' => $trip->meta_title, 'meta_description' => $trip->meta_description, 'content_data' => TripContentData::forTrip($trip)];
    }

    /** @param array<string,mixed> $source @param array<string,mixed> $values @return array<string,mixed> */
    private function contentFromInput(array $source, array $values): array
    {
        $content = $source;
        foreach (['overview', 'itinerary', 'comfort_car', 'included_items', 'not_included_items'] as $field) {
            $translated = trim((string) ($values[$field] ?? ''));
            $content[$field] = $translated !== '' ? $translated : ($source[$field] ?? '');
        }
        // Countries and stops are shared catalogue data and intentionally remain English/source-only.
        $content['countries'] = $source['countries'] ?? [];
        $content['stops'] = $source['stops'] ?? [];
        return $content;
    }
}
