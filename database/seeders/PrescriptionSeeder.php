<?php

namespace Database\Seeders;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        Prescription::factory()
            ->count(10)
            ->has(PrescriptionItem::factory()->count(2), 'items')
            ->create();
    }
}
