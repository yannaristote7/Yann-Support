<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Appelle le seeder de l'admin
        $this->call(AdminSeeder::class);

        // Tu peux aussi appeler d'autres seeders ici, par exemple :
        // $this->call(ServiceSeeder::class);
        // $this->call(AgentSeeder::class);
    }
}
