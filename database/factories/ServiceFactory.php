<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'key' => str($title)->slug()->toString(),
            'title' => str($title)->title()->toString(),
            'body' => '<p>'.fake()->sentence().'</p>',
            'page' => null,
            'video_path' => null,
            'comparison_images' => [],
            'booking_url' => 'tel:7796376170/en',
            'cta_apply' => 'Make an appointment',
            'cta_learn' => 'Learn more',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
