<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
//     Category::insert([
// 'name'=>'الكترونيات'
//     ]);
    $this->call([
        // SettingSeeder::class,
        // UserSeeder::class,
        // CategorySeeder::class,
        // ProductSeeder::class
        Permission::create(['name'=>'edit users']),
        Permission::create(['name'=>'delete users'])
    ]);

    }
}
