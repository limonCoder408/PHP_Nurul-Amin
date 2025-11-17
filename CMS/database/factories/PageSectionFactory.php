<?php

namespace Database\Factories;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PageSection>
 */
class PageSectionFactory extends Factory
{
    protected $model = PageSection::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_id' => Page::factory(),
            'type' => fake()->randomElement(['hero', 'about_us', 'our_story', 'why_online', 'welcome', 'values']),
            'title' => fake()->sentence(4),
            'subtitle' => fake()->sentence(6),
            'description' => fake()->paragraph(),
            'content' => json_encode(['key' => 'value']),
            'background_image_id' => null,
            'icon' => fake()->randomElement(['star', 'moon', 'sunburst', 'cloud', null]),
            'button_text' => fake()->words(2, true),
            'button_link' => fake()->url(),
            'button_style' => fake()->randomElement(['primary', 'secondary', 'outline']),
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the section is a hero section.
     */
    public function hero(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'hero',
            'icon' => null,
        ]);
    }

    /**
     * Indicate that the section is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
