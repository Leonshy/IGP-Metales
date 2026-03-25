<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndUsersSeeder::class,
            SiteSettingsSeeder::class,
            CategoriesSeeder::class,
            CertificationsSeeder::class,
            ProductsSeeder::class,
            ServicesSeeder::class,
            PostsSeeder::class,
            DocumentsSeeder::class,
            PagesSeeder::class,
            BannersSeeder::class,
        ]);
    }
}
