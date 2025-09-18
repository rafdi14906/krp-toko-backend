<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class IndonesianRegionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('villages')->truncate();
        // DB::table('districts')->truncate();
        // DB::table('regencies')->truncate();
        // DB::table('provinces')->truncate();
        // DB::table('countries')->truncate();

        // Insert negara Indonesia
        DB::table('countries')->insertGetId([
            'code' => 'ID',
            'name' => 'Indonesia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // $response = Http::get('https://raw.githubusercontent.com/kodewilayah/permendagri-72-2019/main/dist/base.csv');
        // $content = $response->body();
        $content = File::get(storage_path('app/private/indonesian_regional.csv'));
        $lines = preg_split('/\R/', trim($content));

        $limit = 999;
        foreach ($lines as $key => $line) {
            if ($limit && $key > $limit) break;
            [$code, $name] = str_getcsv($line); // parsing CSV per baris

            $segments = explode('.', $code);
            dump($segments);

            if (count($segments) === 1) {
                // Provinsi
                DB::table('provinces')->insert([
                    'code' => $code,
                    'country_code' => 'ID',
                    'name' => ucwords(strtolower($name)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } elseif (count($segments) === 2) {
                // Kabupaten/Kota
                DB::table('regencies')->insert([
                    'code' => $code,
                    'province_code' => $segments[0],
                    'name' => ucwords(strtolower($name)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } elseif (count($segments) === 3) {
                // Kecamatan
                DB::table('districts')->insert([
                    'code' => $code,
                    'regency_code' => $segments[0] . '.' . $segments[1],
                    'name' => ucwords(strtolower($name)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } elseif (count($segments) === 4) {
                // Desa/Kelurahan
                DB::table('villages')->insert([
                    'code' => $code,
                    'district_code' => $segments[0] . '.' . $segments[1] . '.' . $segments[2],
                    'name' => ucwords(strtolower($name)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
