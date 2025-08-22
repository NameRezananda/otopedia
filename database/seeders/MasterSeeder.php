<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // kategori
        $categories = ['City Car','Hatchback','Sedan','SUV','MPV','Pickup'];
        foreach ($categories as $c) {
            \App\Models\VehicleCategory::firstOrCreate(
                ['slug' => \Str::slug($c)],
                ['name' => $c]
            );
        }

        // body type
        $bodies = ['Hatchback','Sedan','SUV','MPV','Pickup','Wagon','Van'];
        foreach ($bodies as $b) {
            \App\Models\BodyType::firstOrCreate(
                ['slug' => \Str::slug($b)],
                ['name' => $b]
            );
        }

        // fitur dasar
        $features = [
            ['name'=>'Airbag Depan','group_name'=>'Safety'],
            ['name'=>'ABS','group_name'=>'Safety'],
            ['name'=>'ESC','group_name'=>'Safety'],
            ['name'=>'Cruise Control','group_name'=>'Convenience'],
            ['name'=>'Head Unit Touchscreen','group_name'=>'Infotainment'],
            ['name'=>'Apple CarPlay/Android Auto','group_name'=>'Infotainment'],
            ['name'=>'Camera Mundur','group_name'=>'Convenience'],
        ];
        foreach ($features as $f) {
            \App\Models\Feature::firstOrCreate(
                ['slug'=>\Str::slug($f['name'])],
                ['name'=>$f['name'],'group_name'=>$f['group_name']]
            );
        }

        // contoh brand
        \App\Models\Brand::firstOrCreate(['slug'=>'toyota'], ['name'=>'Toyota','country'=>'Japan']);
        \App\Models\Brand::firstOrCreate(['slug'=>'honda'],  ['name'=>'Honda','country'=>'Japan']);
    }

}
