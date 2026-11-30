<?php

namespace Database\Factories;

use App\Models\InstagramReel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstagramReel>
 */
class InstagramReelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'url' => fake()->unique()->numerify('https://www.instagram.com/reel/##########/?igsh=##########'),
            'thumbnail_path' => 'instagram-reels/'.fake()->uuid().'.jpg',
            'thumbnail_width' => 680,
            'thumbnail_height' => 982,
            'alt_text' => fake()->sentence(4),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}
