<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_categories')->insert([
            ['name' => 'Indoor Plants', 'slug' => 'indoor-plants', 'image' => '/storage/categories/indoor-plants.png'],
            ['name' => 'Outdoor Plants', 'slug' => 'outdoor-plants', 'image' => '/storage/categories/outdoor-plants.png'],
            ['name' => 'Pots & Planters', 'slug' => 'pots-planters', 'image' => '/storage/categories/pots.png'],
            ['name' => 'Gardening Tools', 'slug' => 'gardening-tools', 'image' => '/storage/categories/tools.png'],
            ['name' => 'Fertilizers & Soil', 'slug' => 'fertilizers-soil', 'image' => '/storage/categories/indoor-plants.png'],
            ['name' => 'Plant Seeds', 'slug' => 'plant-seeds', 'image' => '/storage/categories/outdoor-plants.png'],
            ['name' => 'Plant Care', 'slug' => 'plant-care', 'image' => '/storage/categories/pots.png'],
            ['name' => 'Flowering Plants', 'slug' => 'flowering-plants', 'image' => '/storage/categories/tools.png'],
        ]);
    }
}
