<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 */
class TagFactory extends Factory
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
        ];
    }

    public function defaultTags(): static
    {
        return $this->sequence(
            ['name' => 'Laravel','slug'=>'laravel'],
            ['name' => 'VueJS','slug'=>'vuejs'],
            ['name' => 'API','slug'=>'api'],
            ['name' => 'Docker','slug'=>'docker'],
            ['name' => 'React','slug'=>'react'],
            ['name' => 'TDD','slug'=>'tdd'],
            ['name' => 'Microservices','slug'=>'microservices'],
            ['name' => 'DevOps','slug'=>'devops'],
            ['name' => 'Authentication','slug'=>'authentication'],
            ['name' => 'Testing','slug'=>'testing'],
            ['name' => 'Pygame','slug'=>'pygame'],
            ['name' => 'Game','slug'=>'game'],
            ['name' => 'Website design','slug'=>'website-design'],
            ['name' => 'CSS','slug'=>'css'],
            ['name' => 'JS','slug'=>'js'],
            ['name' => 'HTML','slug'=>'html'],
            ['name' => 'PHP','slug'=>'php'],
            ['name' => 'OOP','slug'=>'oop'],
            ['name' => 'CRUD','slug'=>'crud'],
            ['name' => 'Desktop','slug'=>'desktop'],
        );
    }
}
