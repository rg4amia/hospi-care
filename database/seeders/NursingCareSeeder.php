<?php

namespace Database\Seeders;

use App\Models\NursingCare;
use Illuminate\Database\Seeder;

class NursingCareSeeder extends Seeder
{
    public function run(): void
    {
        NursingCare::factory()->count(10)->create();
    }
}
