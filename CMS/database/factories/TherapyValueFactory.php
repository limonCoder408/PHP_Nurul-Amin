<?php

namespace Database\Factories;

use App\Models\TherapyValue;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TherapyValue>
 */
class TherapyValueFactory extends Factory
{
    protected $model = TherapyValue::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Instillation of Hope',
            'Universality',
            'Imparting Information',
            'Altruism',
            'Corrective Recapitulation of the Primary Family Group',
            'Development of Socializing Techniques',
            'Group Cohesiveness',
            'Interpersonal Learning',
            'Imitative Behavior',
            'Catharsis',
        ];
        $title = fake()->randomElement($titles);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(3),
            'icon' => fake()->word(),
            'icon_image_id' => null,
            'category' => fake()->randomElement(['emotional', 'social', 'cognitive', null]),
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the value is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
