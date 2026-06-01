<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Values match the 'categorie' column used in BookFactory
        $categories = ['Classique', 'Science Fiction', 'Fantastique', 'Horreur', 'Romance', 'Mystere', 'Nouveau'];

        foreach ($categories as $name) {
            \App\Models\Categorie::firstOrCreate(['name' => $name]);
        }
    }
}
