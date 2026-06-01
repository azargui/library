<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Values match the 'type' column used in BookFactory
        $types = ['Texte', 'Image', 'Audio', 'Video'];

        foreach ($types as $name) {
            \App\Models\Type::firstOrCreate(['name' => $name]);
        }
    }
}
