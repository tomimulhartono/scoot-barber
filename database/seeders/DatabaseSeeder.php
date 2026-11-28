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
        $this->call([
            UserSeeder::class,
            PackageSeeder::class,
            ItemSeeder::class,
        ]);

        if (app()->isLocal()) {
            $this->call(TransactionSeeder::class);
        }
    }
}
