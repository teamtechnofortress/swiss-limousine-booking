<?php

namespace App\Services\Trips;

final class TripTranslationContentRenderer
{
    /** @param array<string, mixed> $content */
    public function render(array $content, string $locale, string $title): string
    {
        $labels = $this->labels($locale);
        $html = '';
        if (! empty($content['hero_image_url'])) $html .= '<section class="tour-hero-image-section"><img src="'.e($content['hero_image_url']).'" alt="'.e($title).'" class="tour-hero-image"></section>';
        if (trim((string) ($content['overview'] ?? '')) !== '') $html .= '<section class="tour-overview-section"><h2 class="section-title">'.e($labels['overview']).'</h2><p class="section-text">'.e($content['overview']).'</p></section>';
        if (! empty($content['countries'])) {
            $html .= '<section class="tour-countries-section"><h2 class="section-title">'.e($labels['countries']).'</h2><ul class="country-flags-list">';
            foreach ($content['countries'] as $country) { $name = trim((string) ($country['name'] ?? '')); if ($name === '') continue; $logo = $country['logo_url'] ?? null; $html .= '<li class="country-pill">'.($logo ? '<img src="'.e($logo).'" alt="" class="flag-icon">' : '').'<span>'.e($name).'</span></li>'; }
            $html .= '</ul></section>';
        }
        if (! empty($content['stops'])) {
            $stops = array_values(array_filter($content['stops'], fn (array $stop): bool => trim((string) ($stop['city'] ?? '')) !== ''));
            if ($stops !== []) { $html .= '<section class="tour-stops-section"><h2 class="section-title">'.e($labels['stops']).'</h2><div class="stops-grid">'; foreach ($stops as $index => $stop) { $image = $stop['image_url'] ?? null; $html .= '<article class="stop-card"><span class="stop-number">'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT).'</span>'.($image ? '<img src="'.e($image).'" alt="'.e($stop['city']).'" class="stop-image">' : '').'<h4 class="stop-city">'.e($stop['city']).'</h4><p class="stop-country">'.e($stop['country'] ?? '').'</p></article>'; } $html .= '</div></section>'; }
        }
        if (trim((string) ($content['itinerary'] ?? '')) !== '') { $html .= '<section class="tour-itinerary-section"><h2 class="section-title">'.e($labels['itinerary']).'</h2><ul class="itinerary-timeline">'; foreach (preg_split('/\n\s*\n|\n/', trim((string) $content['itinerary'])) ?: [] as $block) { [$heading, $description] = array_pad(explode('|', trim($block), 2), 2, ''); if (trim($heading) === '') continue; $html .= '<li class="itinerary-item"><strong class="itinerary-time">'.e(trim($heading)).'</strong>'.(trim($description) !== '' ? '<p class="itinerary-desc">'.e(trim($description)).'</p>' : '').'</li>'; } $html .= '</ul></section>'; }
        if (trim((string) ($content['comfort_car'] ?? '')) !== '') $html .= '<section class="tour-comfort-section"><h2 class="section-title">'.e($labels['comfort']).'</h2><h3 class="comfort-car">'.e($content['comfort_car']).'</h3></section>';
        if (trim((string) ($content['included_items'] ?? '')) !== '' || trim((string) ($content['not_included_items'] ?? '')) !== '') { $html .= '<section class="tour-inclusions-section">'; foreach ([['included_items', 'included-list', 'included'], ['not_included_items', 'not-included-list', 'not_included']] as [$field, $class, $label]) { if (trim((string) ($content[$field] ?? '')) === '') continue; $html .= '<article class="'.$class.'"><h4 class="'.($label === 'included' ? 'included-title' : 'not-included-title').'">'.e($labels[$label]).'</h4><ul>'; foreach (preg_split('/\R/', (string) $content[$field]) ?: [] as $item) if (trim($item) !== '') $html .= '<li>'.e(trim($item)).'</li>'; $html .= '</ul></article>'; } $html .= '</section>'; }
        return $html;
    }

    /** @return array<string, string> */
    private function labels(string $locale): array
    {
        return match ($locale) {
            'de' => ['overview' => 'Tourübersicht', 'countries' => 'Besuchte Länder', 'stops' => 'Besondere Stopps', 'itinerary' => 'Ihr Reiseablauf', 'comfort' => 'Ihr Reisekomfort', 'included' => 'Inklusive', 'not_included' => 'Nicht inklusive'],
            'fr' => ['overview' => 'Aperçu du tour', 'countries' => 'Pays visités', 'stops' => 'Étapes remarquables', 'itinerary' => 'Votre itinéraire', 'comfort' => 'Votre confort', 'included' => 'Inclus', 'not_included' => 'Non inclus'],
            'it' => ['overview' => 'Panoramica del tour', 'countries' => 'Paesi visitati', 'stops' => 'Tappe speciali', 'itinerary' => 'Il tuo itinerario', 'comfort' => 'Il tuo comfort', 'included' => 'Incluso', 'not_included' => 'Non incluso'],
            'es' => ['overview' => 'Resumen del tour', 'countries' => 'Países visitados', 'stops' => 'Paradas destacadas', 'itinerary' => 'Tu itinerario', 'comfort' => 'Tu comodidad', 'included' => 'Incluido', 'not_included' => 'No incluido'],
            default => ['overview' => 'Tour Overview', 'countries' => 'Countries Covered', 'stops' => 'Incredible Stops', 'itinerary' => 'Your Tour Itinerary', 'comfort' => 'Your Travel Comfort', 'included' => "What's Included", 'not_included' => 'Not Included'],
        };
    }
}
