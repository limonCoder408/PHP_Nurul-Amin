<?php

namespace Database\Factories;

use App\Models\MentalHealthChallenge;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MentalHealthChallenge>
 */
class MentalHealthChallengeFactory extends Factory
{
    protected $model = MentalHealthChallenge::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['Depression', 'Anxiety', 'Overwhelm', 'Stress', 'Hopelessness', 'Fear'];
        $name = fake()->randomElement($names);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'icon' => fake()->word(),
            'icon_image_id' => null,
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the challenge is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
