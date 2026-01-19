<?php

namespace Database\Factories;

use App\Models\AksesLevel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();
        $fullName = $firstName.' '.$lastName;
        $username = strtolower($firstName.'.'.$lastName) . rand(1, 100);

        return [
            'IDUser' => function () {
                // We use MstUser to get the code logic as User model might not have it or it's the same table
                // Actually User model has same table 'mstuser'.
                // But User model in this project does NOT have getKode() method shown in previous reads?
                // Wait, I read User.php and it didn't have getKode(). MstUser.php has it.
                // Since they share the table, I can use MstUser to generate ID or copy logic.
                // I'll instantiate MstUser just for the ID generation if needed, or better, implement it here.

                $tahun = date('Y');
                // Use MstUser logic for ID generation to avoid duplication or use MstUser directly
                $model = new \App\Models\MstUser;
                return $model->getKode();
            },
            'NamaLengkap' => $fullName,
            'UserName' => $username,
            'Password' => static::$password ??= Hash::make('password'),
            'Email' => $this->faker->unique()->safeEmail(),
            'NoHP' => $this->faker->phoneNumber(),
            'Alamat' => $this->faker->address(),
            'IsAktif' => 1,
            'KodeLevel' => function () {
                return AksesLevel::inRandomOrder()->first()?->KodeLevel ?? 3;
            },
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
