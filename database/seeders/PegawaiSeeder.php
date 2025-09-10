<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory as Faker;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // insert data ke tabel pegawai
        // DB::table('pegawai')->insert([
        //     'pegawai_nama' => 'Rudi',
        //     'pegawai_jabatan' => 'Web Designer',
        //     'pegawai_umur' => 25,
        //     'pegawai_alamat' => 'JL. Jogja'
        // ]);
        
        // insert data tabel pegawai menggunakan faker
        $faker = Faker::create('id_ID');
        for($i = 1; $i <= 50; $i++){
            DB::table('pegawai')->insert([
                'pegawai_nama' => $faker->name,
                'pegawai_jabatan' => $faker->jobTitle,
                'pegawai_umur' => $faker->numberBetween(25,40),
                'pegawai_alamat' => $faker->address
            ]);
        }
    }
}
