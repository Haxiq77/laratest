<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopSeeder extends Seeder
{
    public function run()
    {
        DB::table('shops')->insert([
            [
                'name'=>'Central Mall',
                'type'=>'Shopping Mall',
                'distance'=>0.8,
                'image_path'=>'images/shops/centralMall.png',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'name'=>'Corner Food Court',
                'type'=>'Food Court',
                'distance'=>0.4,
                'image_path'=>'images/shops/foodcourt.jpg',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'name'=>'Riverside Plaza',
                'type'=>'Shopping Mall',
                'distance'=>1.3,
                'image_path'=>'images/shops/riverside.jpg',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ]);
    }
}
