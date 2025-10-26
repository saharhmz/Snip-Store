<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Language>
 */
class LanguageFactory extends Factory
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
//            'extension' => $this->faker->fileExtension(),
        ];
    }

    public function defaultLanguages(): static
    {
        return $this->sequence(
            ['name' => 'PHP',        'slug' => 'php',        'extension' => 'php'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'extension' => 'js'],
            ['name' => 'Python',     'slug' => 'python',     'extension' => 'py'],
            ['name' => 'Java',       'slug' => 'java',       'extension' => 'java'],
            ['name' => 'C#',         'slug' => 'c-sharp',    'extension' => 'cs'],
            ['name' => 'C++',        'slug' => 'cpp',        'extension' => 'cpp'],
            ['name' => 'Go',         'slug' => 'go',         'extension' => 'go'],
            ['name' => 'TypeScript', 'slug' => 'typescript', 'extension' => 'ts'],
            ['name' => 'Ruby',       'slug' => 'ruby',       'extension' => 'rb'],
            ['name' => 'Kotlin',     'slug' => 'kotlin',     'extension' => 'kt'],
            ['name' => 'HTML',     'slug' => 'html',     'extension' => 'html'],
        );
    }
}
