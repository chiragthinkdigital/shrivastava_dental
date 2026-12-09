<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Services\ServiceCatalog;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = new ServiceCatalog;

        foreach ($catalog->seedEntries() as $index => $entry) {
            $media = is_array($entry['media'] ?? null) ? $entry['media'] : [];

            Service::query()->updateOrCreate(
                ['key' => $entry['key']],
                [
                    'title' => $entry['title'] ?? '',
                    'body' => $entry['body'] ?? '',
                    'page' => $entry['page'] ?? null,
                    'video_path' => $media['video'] ?? null,
                    'comparison_images' => $media['vcis'] ?? [],
                    'booking_url' => $entry['bookingUrl'] ?? 'tel:7796376170/en',
                    'cta_apply' => data_get($entry, 'cta.apply', 'Make an appointment'),
                    'cta_learn' => data_get($entry, 'cta.learn', 'Learn more'),
                    'sort_order' => $index,
                    'is_active' => true,
                ],
            );
        }
    }
}
