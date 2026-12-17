<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

// Model
use App\Models\Animal;
use App\Models\Habitat;
use App\Models\Announcement;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Animal::truncate();
        Habitat::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Habitat::factory(50)->create();
        Animal::factory(100)->create();
        Announcement::factory(30)->create();
        User::factory(4)->create();
    }
}
