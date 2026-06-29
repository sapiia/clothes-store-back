<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 10, 200);
        $sizes = fake()->randomElements(['XS', 'S', 'M', 'L', 'XL', 'XXL'], rand(2, 5));

        return [
            'name' => fake()->words(rand(2, 3), true),
            'slug' => fake()->unique()->slug(),
            'category_id' => Category::inRandomOrder()->first()?->id ?? 1,
            'description' => fake()->paragraph(),
            'price' => $price,
            'image' => null,
            'stock' => fake()->numberBetween(0, 200),
            'status' => fake()->randomElement(['active', 'limited', 'archive']),
            'rating' => fake()->randomFloat(1, 1, 5),
            'sizes' => $sizes,
        ];
    }
}
