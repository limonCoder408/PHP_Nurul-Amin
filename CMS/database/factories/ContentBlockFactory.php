<?php

namespace Database\Factories;

use App\Models\ContentBlock;
use App\Models\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContentBlock>
 */
class ContentBlockFactory extends Factory
{
    protected $model = ContentBlock::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_section_id' => PageSection::factory(),
            'type' => fake()->randomElement(['text', 'image', 'video', 'button', 'icon', 'paragraph']),
            'title' => fake()->sentence(3),
            'content' => fake()->paragraph(),
            'media_id' => null,
            'icon' => fake()->randomElement(['star', 'moon', 'sunburst', null]),
            'additional_data' => json_encode(['key' => 'value']),
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the block is a text block.
     */
    public function text(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'text',
            'content' => fake()->paragraph(),
        ]);
    }

    /**
     * Indicate that the block is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
