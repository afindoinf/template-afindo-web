<?php

namespace Database\Factories;

use App\Models\FiturLevel;
use App\Models\AksesLevel;
use App\Models\ServerFitur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FiturLevel>
 */
class FiturLevelFactory extends Factory
{
    protected $model = FiturLevel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'KodeLevel' => null, // Will be set when creating
            'KodeFitur' => null, // Will be set when creating
            'ViewData' => $this->faker->boolean(80), // 80% chance of view permission
            'AddData' => $this->faker->boolean(60), // 60% chance of add permission
            'EditData' => $this->faker->boolean(50), // 50% chance of edit permission
            'DeleteData' => $this->faker->boolean(30), // 30% chance of delete permission
            'PrintData' => $this->faker->boolean(70), // 70% chance of print permission
        ];
    }

    /**
     * Create permissions for specific access level and feature
     */
    public function forLevelAndFeature(string $kodeLevel, int $kodeFitur): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => $kodeLevel,
            'KodeFitur' => $kodeFitur,
        ]);
    }

    /**
     * Create full permissions (all access)
     */
    public function fullAccess(): static
    {
        return $this->state(fn (array $attributes) => [
            'ViewData' => 1,
            'AddData' => 1,
            'EditData' => 1,
            'DeleteData' => 1,
            'PrintData' => 1,
        ]);
    }

    /**
     * Create read-only permissions
     */
    public function readOnly(): static
    {
        return $this->state(fn (array $attributes) => [
            'ViewData' => 1,
            'AddData' => 0,
            'EditData' => 0,
            'DeleteData' => 0,
            'PrintData' => 1,
        ]);
    }

    /**
     * Create basic permissions (view, add, edit)
     */
    public function basicAccess(): static
    {
        return $this->state(fn (array $attributes) => [
            'ViewData' => 1,
            'AddData' => 1,
            'EditData' => 1,
            'DeleteData' => 0,
            'PrintData' => 1,
        ]);
    }

    /**
     * Create no permissions
     */
    public function noAccess(): static
    {
        return $this->state(fn (array $attributes) => [
            'ViewData' => 0,
            'AddData' => 0,
            'EditData' => 0,
            'DeleteData' => 0,
            'PrintData' => 0,
        ]);
    }

    /**
     * Create administrator permissions
     */
    public function administrator(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 'ADM',
            'ViewData' => 1,
            'AddData' => 1,
            'EditData' => 1,
            'DeleteData' => 1,
            'PrintData' => 1,
        ]);
    }

    /**
     * Create manager permissions
     */
    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 'MGR',
            'ViewData' => 1,
            'AddData' => 1,
            'EditData' => 1,
            'DeleteData' => 0,
            'PrintData' => 1,
        ]);
    }

    /**
     * Create cashier permissions
     */
    public function cashier(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 'CSH',
            'ViewData' => 1,
            'AddData' => 1,
            'EditData' => 0,
            'DeleteData' => 0,
            'PrintData' => 1,
        ]);
    }

    /**
     * Create staff permissions
     */
    public function staff(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 'STF',
            'ViewData' => 1,
            'AddData' => 0,
            'EditData' => 0,
            'DeleteData' => 0,
            'PrintData' => 1,
        ]);
    }
}