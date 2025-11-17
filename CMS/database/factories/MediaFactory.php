<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    protected $model = Media::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fileName = fake()->word() . '.' . fake()->fileExtension();
        $type = fake()->randomElement(['image', 'video', 'icon', 'document']);

        return [
            'name' => fake()->sentence(3),
            'file_name' => $fileName,
            'file_path' => 'media/' . Str::random(10) . '/' . $fileName,
            'mime_type' => $type === 'image' ? 'image/jpeg' : ($type === 'video' ? 'video/mp4' : 'application/octet-stream'),
            'file_size' => fake()->numberBetween(1000, 10000000),
            'type' => $type,
            'alt_text' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'collection' => fake()->randomElement(['hero', 'about', 'gallery', 'values', null]),
            'order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the media is an image.
     */
    public function image(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'image',
            'mime_type' => 'image/jpeg',
            'file_name' => fake()->word() . '.jpg',
        ]);
    }

    /**
     * Indicate that the media is a video.
     */
    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'video',
            'mime_type' => 'video/mp4',
            'file_name' => fake()->word() . '.mp4',
        ]);
    }

    /**
     * Indicate that the media is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
