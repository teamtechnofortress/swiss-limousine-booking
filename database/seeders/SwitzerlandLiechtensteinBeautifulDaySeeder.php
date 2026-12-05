<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\TripContentSeeder;

/** Draft content based on the supplied Switzerland and Liechtenstein tour artwork. */
final class SwitzerlandLiechtensteinBeautifulDaySeeder extends TripContentSeeder
{
    public function run(): void
    {
        $content = [
            'overview' => 'Enjoy one beautiful private day exploring Switzerland and Liechtenstein. Discover Swiss chocolate, traditional Alpine villages, Vaduz, scenic mountain viewpoints and the turquoise waters of Walensee, with a flexible guide-led experience from Zurich.',
            'hero_image_path' => null,
            'hero_image_url' => 'https://placehold.co/1920x800/173b63/ffffff?text=Replace+Switzerland+Liechtenstein+Tour+Hero+Image',
            'countries' => [
                ['name' => 'Switzerland', 'logo_url' => 'https://placehold.co/240x160/f8fafc/173b63?text=Switzerland'],
                ['name' => 'Liechtenstein', 'logo_url' => 'https://placehold.co/240x160/f8fafc/173b63?text=Liechtenstein'],
            ],
            'stops' => [
                ['city' => 'House of Läderach', 'country' => 'Switzerland', 'image_url' => 'https://placehold.co/960x640/173b63/ffffff?text=Replace+Laderach+Image'],
                ['city' => 'Heidi Village – Heididorf', 'country' => 'Switzerland', 'image_url' => 'https://placehold.co/960x640/173b63/ffffff?text=Replace+Heidi+Village+Image'],
                ['city' => 'Vaduz City', 'country' => 'Liechtenstein', 'image_url' => 'https://placehold.co/960x640/173b63/ffffff?text=Replace+Vaduz+City+Image'],
                ['city' => 'Vaduz Castle Viewpoint', 'country' => 'Liechtenstein', 'image_url' => 'https://placehold.co/960x640/173b63/ffffff?text=Replace+Vaduz+Castle+Image'],
                ['city' => 'Planken Village Viewpoint', 'country' => 'Liechtenstein', 'image_url' => 'https://placehold.co/960x640/173b63/ffffff?text=Replace+Planken+Image'],
                ['city' => 'Walensee Viewpoint', 'country' => 'Switzerland', 'image_url' => 'https://placehold.co/960x640/173b63/ffffff?text=Replace+Walensee+Image'],
            ],
            'itinerary' => implode("\n\n", [
                '08:00 AM – Depart Zurich | Meet your private guide and begin a relaxed eight-hour journey through Switzerland and Liechtenstein.',
                '09:00 AM – House of Läderach, Switzerland | Discover the Swiss chocolate experience, enjoy tastings and make your own chocolate if you wish.',
                '10:30 AM – Heidi Village – Heididorf | Step into the world of Heidi, meet the goats and enjoy the traditional Swiss village and Alpine scenery.',
                '12:00 PM – Vaduz City, Liechtenstein | Explore the capital, collect a Liechtenstein passport stamp, shop and enjoy free time for lunch.',
                '01:30 PM – Vaduz Castle Viewpoint | Take in panoramic views over Vaduz, the Rhine Valley and the surrounding Alps.',
                '02:30 PM – Planken Village Viewpoint | Visit this peaceful mountain village and enjoy scenic views across the Rhine Valley.',
                '03:15 PM – Walensee Viewpoint | Admire the turquoise lake and dramatic mountains before beginning the return journey.',
                '04:00 PM – Return to Zurich | Finish your beautiful day with memories of Switzerland and Liechtenstein.',
            ]),
            'comfort_car' => 'Vehicle details to be confirmed',
            'included_items' => implode("\n", [
                'Private guide throughout the day',
                'Flexible itinerary with local suggestions and tips',
                'Help with activities and photo stops',
                'Comfortable and smooth private experience',
            ]),
            'not_included_items' => implode("\n", [
                'Chocolate tastings, workshops and entrance fees',
                'Meals and beverages',
                'Personal purchases and gratuities',
            ]),
        ];

        $this->seedTrip('switzerland-liechtenstein-beautiful-day', [
            'title' => 'One Beautiful Day: Exploring Switzerland & Liechtenstein',
            'subtitle' => 'A private eight-hour journey through Swiss chocolate, Alpine villages and Liechtenstein viewpoints.',
            'summary' => 'Discover House of Läderach, Heidi Village, Vaduz, Planken and Walensee on a flexible private day trip from Zurich, returning by 4:00 PM.',
            'region' => 'Switzerland & Liechtenstein',
            'status' => 'draft', 'pricing_mode' => 'enquiry', 'fixed_departures_only' => false, 'meeting_point_required' => false, 'pickup_locations_only' => false,
            'min_travellers' => 1, 'max_travellers' => 7, 'traveller_limits_enabled' => true, 'is_featured' => false, 'sort_order' => 5,
            'meta_title' => 'Switzerland & Liechtenstein Private Day Trip from Zurich',
            'meta_description' => 'Explore Swiss chocolate, Heidi Village, Vaduz, Planken and Walensee on a private eight-hour tour from Zurich.',
        ], $content);
    }
}
