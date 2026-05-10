<?php

namespace Database\Factories;

use App\Models\Tamu;
use Illuminate\Database\Eloquent\Factories\Factory;

class TamuFactory extends Factory
{
    protected $model = Tamu::class;

    public function definition(): array
    {
        return [

            'nama_pengunjung' => fake()->name(),

            'instansi_asal' => fake()->company(),

            'tanggal_kunjungan' => fake()->date(),

            'keperluan_kunjungan' => fake()->randomElement([

                'Studi Industri',
                'Observasi Lapangan',
                'Kerja Sama Instansi',
                'Kunjungan Edukasi'

            ]),

            'nomor_kontak' => fake()->phoneNumber(),

        ];
    }
}