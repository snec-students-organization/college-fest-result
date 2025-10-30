<?php

namespace Database\Seeders;

use App\Models\FestResult;
use Illuminate\Database\Seeder;

class FestResultSeeder extends Seeder
{
    public function run(): void
    {
        FestResult::factory()->count(20)->create();
    }
}


