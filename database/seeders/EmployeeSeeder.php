<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        // Seed provinsi
        $provinceId = DB::table('provinces')->insertGetId([
            'nama' => 'Jawa Timur',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Seed kabupaten
        $kabupatenId = DB::table('kabupatens')->insertGetId([
            'nama' => 'Surabaya',
            'province_id' => $provinceId,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Seed kecamatan
        $kecamatanId = DB::table('kecamatans')->insertGetId([
            'nama' => 'Wonokromo',
            'kabupaten_id' => $kabupatenId,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Seed data orang
        DB::table('orangons')->insert([
            'nama' => 'Allsyah Brawinatha',
            'notelpon' => '0898736378',
            'province_id' => $provinceId,
            'kabupaten_id' => $kabupatenId,
            'kecamatan_id' => $kecamatanId,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
