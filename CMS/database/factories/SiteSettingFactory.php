<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    protected $model = SiteSetting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->word() . '.' . fake()->word(),
            'value' => fake()->sentence(),
            'type' => fake()->randomElement(['text', 'image', 'url', 'json', 'boolean', 'integer']),
            'group' => fake()->randomElement(['general', 'header', 'footer', 'social', 'seo']),
            'description' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the setting is for header.
     */
    public function header(): static
    {
        return $this->state(fn (array $attributes) => [
            'group' => 'header',
            'key' => 'header.' . fake()->word(),
        ]);
    }

    /**
     * Indicate that the setting is for social media.
     */
    public function social(): static
    {
        return $this->state(fn (array $attributes) => [
            'group' => 'social',
            'key' => 'social.' . fake()->word(),
            'type' => 'url',
            'value' => fake()->url(),
        ]);
    }
}
