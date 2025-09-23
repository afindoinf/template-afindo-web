<?php

namespace Database\Factories;

use App\Models\MstUser;
use App\Models\AksesLevel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstUser>
 */
class MstUserFactory extends Factory
{
    protected $model = MstUser::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();
        $fullName = $firstName . ' ' . $lastName;
        
        return [
            'IDUser' => function () {
                $model = new MstUser();
                return $model->getKode();
            },
            'NamaUser' => $fullName,
            'AlamatUser' => $this->faker->address(),
            'NIP' => $this->faker->numerify('##########'),
            'Username' => strtolower($firstName . '.' . $lastName),
            'Password' => Hash::make('password'),
            'NoHP' => $this->faker->phoneNumber(),
            'IsAktif' => $this->faker->boolean(90),
            'KodeLevel' => function () {
                return AksesLevel::inRandomOrder()->first()?->KodeLevel ?? 3;
            },
            'Email' => $this->faker->unique()->safeEmail(),
        ];
    }



    /**
     * Create active user
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsAktif' => 1,
        ]);
    }

    /**
     * Create inactive user
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsAktif' => 0,
        ]);
    }

    /**
     * Create user with specific access level
     */
    public function withLevel(string $kodeLevel): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => $kodeLevel,
        ]);
    }

    /**
     * Create administrator user
     */
    public function administrator(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 1,
            'IsAktif' => 1,
        ]);
    }

    /**
     * Create manager user
     */
    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 2,
            'IsAktif' => 1,
        ]);
    }

    /**
     * Create cashier user
     */
    public function cashier(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeLevel' => 4,
            'IsAktif' => 1,
        ]);
    }
}