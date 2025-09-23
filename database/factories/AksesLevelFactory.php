<?php

namespace Database\Factories;

use App\Models\AksesLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AksesLevel>
 */
class AksesLevelFactory extends Factory
{
    protected $model = AksesLevel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $accessLevels = [
            ['nama' => 'Administrator'],
            ['nama' => 'Manager'],
            ['nama' => 'Supervisor'],
            ['nama' => 'Cashier'],
            ['nama' => 'Staff'],
            ['nama' => 'Operator'],
            ['nama' => 'User'],
            ['nama' => 'Guest'],
        ];
        
        $selectedLevel = $this->faker->randomElement($accessLevels);
        
        return [
            'KodeLevel' => function () {
                $model = new AksesLevel();
                return $model->get_kode();
            },
            'NamaLevel' => $selectedLevel['nama'],
            'IsAktif' => 1,
        ];
    }

    /**
     * Create specific access levels
     */
    public function administrator(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 1,
            'NamaLevel' => 'Administrator',
        ]);
    }

    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 2,
            'NamaLevel' => 'Manager',
        ]);
    }

    public function supervisor(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 3,
            'NamaLevel' => 'Supervisor',
        ]);
    }

    public function cashier(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 4,
            'NamaLevel' => 'Cashier',
        ]);
    }

    public function staff(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 5,
            'NamaLevel' => 'Staff',
        ]);
    }

    public function operator(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 6,
            'NamaLevel' => 'Operator',
        ]);
    }

    public function user(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 7,
            'NamaLevel' => 'User',
        ]);
    }

    public function guest(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 8,
            'NamaLevel' => 'Guest',
        ]);
    }

    /**
     * Create inactive access level
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsAktif' => 0,
        ]);
    }
}