<?php

namespace Database\Factories;

use App\Models\NavigationItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NavigationItem>
 */
class NavigationItemFactory extends Factory
{
    protected $model = NavigationItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $labels = ['Home', 'Group Therapy', 'Tashafi Academy', 'About Us', 'More'];
        $label = fake()->randomElement($labels);

        return [
            'label' => $label,
            'url' => '/' . strtolower(str_replace(' ', '-', $label)),
            'type' => fake()->randomElement(['link', 'dropdown', 'external']),
            'parent_id' => null,
            'icon' => fake()->randomElement(['home', 'therapy', 'academy', 'about', 'more', null]),
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
            'is_external' => false,
        ];
    }

    /**
     * Indicate that the item is a root item (no parent).
     */
    public function root(): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => null,
        ]);
    }

    /**
     * Indicate that the item is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the item is external.
     */
    public function external(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_external' => true,
            'url' => fake()->url(),
        ]);
    }
}
