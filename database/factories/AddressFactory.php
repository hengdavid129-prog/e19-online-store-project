<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'phone' => fake()->numerify('0#########'),
            'address_type' => fake()->randomElement(['home', 'work']),
            'country' => 'Cambodia',
            'province' => fake()->city(),
            'district' => fake()->city(),
            'commune' => fake()->streetName(),
            'house_no' => fake()->buildingNumber(),
            'description' => null,
            'is_default' => false,
        ];
    }

    /**
     * Indicate that this is the user's default address.
     */
    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => true,
        ]);
    }
}
