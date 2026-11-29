<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SuperAdminSeeder::class);

        // Demo doctors/patient/appointment are for local testing only. Never seed them in production.
        if (! app()->isProduction()) {
            $this->call(DemoSeeder::class);
        }
    }
}
