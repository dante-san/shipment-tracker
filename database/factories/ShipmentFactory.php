<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipment>
 */
class ShipmentFactory extends Factory
{
    protected $model = \App\Models\Shipment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['Pending', 'In Transit', 'Delivered'];

        return [
            'tracking_number' => 'TRK-' . strtoupper($this->faker->bothify('????-########')),
            'sender_name'     => $this->faker->name(),
            'sender_address'  => $this->faker->address(),
            'receiver_name'   => $this->faker->name(),
            'receiver_address' => $this->faker->address(),
            'destination_city' => $this->faker->city(),
            'status'          => $this->faker->randomElement($statuses),
            'shipment_date'   => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
        ];
    }
}
