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
        $username = strtolower($firstName . '.' . $lastName);
        
        return [
            'IDUser' => function () {
                $model = new MstUser();
                return $model->getKode();
            },
            'NamaLengkap' => $fullName,
            'UserName' => $username,
            'Password' => Hash::make('password'), // Default password is 'password'
            'Email' => $this->faker->unique()->safeEmail(),
            'NoHP' => $this->faker->phoneNumber(),
            'Alamat' => $this->faker->address(),
            'IsAktif' => $this->faker->boolean(90) ? 1 : 0,
            'KodeLevel' => function () {
                return AksesLevel::inRandomOrder()->first()?->KodeLevel ?? 3;
            },
            'TglDaftar' => now(),
            'StatusUser' => 'ACTIVE',
            'FotoProfile' => null,
            'LastLogin' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'SessionID' => $this->faker->optional(0.3)->uuid,
            'TokenAPI' => $this->faker->optional(0.3)->md5,
            'TglExpiredToken' => $this->faker->optional(0.3)->dateTimeBetween('now', '+1 year'),
            'DeviceID' => $this->faker->optional(0.5)->uuid,
            'DeviceType' => $this->faker->optional(0.5)->randomElement(['iOS', 'Android', 'Web']),
            'AppVersion' => $this->faker->optional(0.5)->numerify('#.#.#'),
            'OSVersion' => $this->faker->optional(0.5)->numerify('#.#.#'),
            'IPAddress' => $this->faker->optional(0.7)->ipv4,
            'UserAgent' => $this->faker->optional(0.7)->userAgent,
            'KetUser' => $this->faker->optional(0.3)->sentence()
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