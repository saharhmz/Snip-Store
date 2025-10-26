<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
//            'name' => $this->faker->word(),
//            'slug' => $this->faker->slug(),
        ];
    }

    public function defaultCategories(): static
    {
        return $this->sequence(
            [
                'name' => 'Frontend',
                'slug' => 'frontend',
            ],
            [
                'name' => 'Backend',
                'slug' => 'backend',
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
            ],
            [
                'name' => 'Mobile',
                'slug' => 'mobile',
            ],
            [
                'name' => 'AI',
                'slug' => 'ai',
            ],
            [
                'name' => 'Game Development',
                'slug' => 'game-development',
            ],
            [
                'name' => 'Desktop Application',
                'slug' => 'desktop-application',
            ]
        );
    }
}
