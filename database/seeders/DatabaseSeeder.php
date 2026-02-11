<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // On demande à DatabaseSeeder d'exécuter tes autres fichiers de seeds
        $this->call([
            UserSeeder::class,    // Pour créer Sarah
            /* ProductSeeder::class, */ // Pour créer tes produits (jus, café...)
        ]);
    }
}
