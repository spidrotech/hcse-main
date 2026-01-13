<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory(),
            'name' => $this->faker->sentence(2),
            'sku' => $this->faker->unique()->word(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'image' => null,
            'state' => 'draft',
        ];
    }

    /**
     * State for published products.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'state' => 'published',
        ]);
    }

    /**
     * State for hidden products.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'state' => 'hidden',
        ]);
    }

    /**
     * State for products with an image.
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => 'images/product-' . $this->faker->uuid() . '.jpg',
        ]);
    }
}
