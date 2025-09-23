<?php

namespace Database\Factories;

use App\Models\MstPerson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstPerson>
 */
class MstPersonFactory extends Factory
{
    protected $model = MstPerson::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isSupplier = $this->faker->boolean(30); // 30% chance of being supplier
        
        return [
            'IDPerson' => function (array $attributes) use ($isSupplier) {
                $model = new MstPerson();
                // Generate ID based on supplier status
                if ($isSupplier) {
                    return $model->getKodeSupplier();
                } else {
                    return $model->getKodeMember();
                }
            },
            'NamaUsaha' => $this->faker->company(),
            'NoHP' => $this->faker->phoneNumber(),
            'Alamat' => $this->faker->address(),
            'IDProv' => function () {
                return \App\Models\MstProvinsi::inRandomOrder()->first()?->IDProv ?? '11';
            },
            'IDKab' => function (array $attributes) {
                $idProv = $attributes['IDProv'] ?? '11';
                return \App\Models\MstKabupaten::where('IDProv', $idProv)->inRandomOrder()->first()?->IDKab ?? '01';
            },
            'IDKec' => function (array $attributes) {
                $idProv = $attributes['IDProv'] ?? '11';
                $idKab = $attributes['IDKab'] ?? '01';
                return \App\Models\MstKecamatan::where('IDProv', $idProv)->where('IDKab', $idKab)->inRandomOrder()->first()?->IDKec ?? '01';
            },
            'IDDesa' => function (array $attributes) {
                $idProv = $attributes['IDProv'] ?? '11';
                $idKab = $attributes['IDKab'] ?? '01';
                $idKec = $attributes['IDKec'] ?? '01';
                return \App\Models\MstDesa::where('IDProv', $idProv)->where('IDKab', $idKab)->where('IDKec', $idKec)->inRandomOrder()->first()?->IDDesa ?? '001';
            },
            'TglRegistrasi' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'Email' => $this->faker->unique()->safeEmail(),
            'Password' => bcrypt('password'),
            'KoorLat' => $this->faker->latitude(-10, 5),
            'KoorLong' => $this->faker->longitude(95, 141),
            'NamaPIC' => substr($this->faker->name(), 0, 20),
            'IsSupplier' => $isSupplier ? 1 : 0,
            'TglVerifikasi' => $this->faker->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'IsVerified' => $this->faker->boolean(80),
            'NPWP' => $this->faker->optional(0.6)->numerify('##.###.###.#-###.###'),
            'FileNPWP' => null,
            'KTP' => $this->faker->numerify('################'),
            'FileKTP' => null,
            'SIA' => $this->faker->optional(0.4)->bothify('SIA-####-????'),
            'FileSIA' => null,
            'SIPA' => $this->faker->optional(0.4)->bothify('SIPA-####-????'),
            'FileSIPA' => null,
            'CDOB' => $this->faker->optional(0.3)->bothify('CDOB-####-????'),
            'FileCDOB' => null,
            'Spesimen' => $this->faker->optional(0.5)->bothify('SPEC-####-????'),
            'FileSpesimen' => null,
        ];
    }

    /**
     * Indicate that the person is a supplier.
     */
    public function supplier(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsSupplier' => 1,
        ]);
    }

    /**
     * Indicate that the person is a customer/member.
     */
    public function customer(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsSupplier' => 0,
        ]);
    }


}