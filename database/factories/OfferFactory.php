<?php

namespace Database\Factories;

use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Offer>
 */
class OfferFactory extends Factory
{
    protected $model = Offer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->paragraph(),
            'image' => 'offers/default-' . $this->faker->uuid() . '.jpg',
            'state' => 'draft',
        ];
    }

    /**
     * State for published offers.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'state' => 'published',
        ]);
    }

    /**
     * State for hidden offers.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'state' => 'hidden',
        ]);
    }

    /**
     * State for specific OfferState.
     */
    public function ofState(\App\Domain\Offer\OfferState $state): static
    {
        return $this->state(fn (array $attributes) => [
            'state' => $state->value,
        ]);
    }

    /**
     * State for offers with an image.
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => 'images/offer-' . $this->faker->uuid() . '.jpg',
        ]);
    }
}
