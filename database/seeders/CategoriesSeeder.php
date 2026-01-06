<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\categories;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Politik', 'Olahraga', 'Teknologi', 'Hiburan'];

        foreach ($categories as $cat) {
            categories::create([
                'name' => $cat
            ]);
        }
    }
}
