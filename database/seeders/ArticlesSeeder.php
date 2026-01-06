<?php

namespace Database\Seeders;
use App\Models\categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\articles;
use App\Models\User;
use Faker\Factory as Faker;

class ArticlesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
            $adminId = User::where('role', 'admin')->first()->id;

            for ($i = 1; $i <= 10; $i++) {
                articles::create([
                    'user_id' => $adminId,
                    'category_id' => categories::all()->random()->id, // Pilih random dari 4 kategori tadi
                    'title' => $faker->sentence(6),
                    'description' => $faker->paragraph(5),
                    'image' => 'news.jpg', // Nama file dummy
                ]);
            }
    }
}
