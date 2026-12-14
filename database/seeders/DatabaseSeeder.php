<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $primaryFacility = Facility::factory()->create([
            'name' => 'Clinique Demo',
            'code' => 'FAC-DEMO',
        ]);

        $secondaryFacility = Facility::factory()->create();

        $roles = [
            'administrateur',
            'médecin',
            'infirmier',
            'réceptionniste',
            'laborantin',
            'pharmacien',
            'caissier',
            'patient',
        ];

        foreach ($roles as $role) {
            Role::findOrCreate($role);
        }

        $permissions = [
            'facility.view',
            'facility.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        User::factory()->create([
            'facility_id' => $primaryFacility->id,
            'name' => 'Admin Demo',
            'email' => 'admin@medicore.test',
        ])->assignRole('administrateur');

        User::factory()->create([
            'facility_id' => $secondaryFacility->id,
            'name' => 'Médecin Demo',
            'email' => 'medecin@medicore.test',
        ])->assignRole('médecin');

        $this->call([
            PatientSeeder::class,
            AppointmentSeeder::class,
            ConsultationSeeder::class,
            AdmissionSeeder::class,
            QueueTicketSeeder::class,
            TeleconsultationSeeder::class,
            PrescriptionSeeder::class,
            PatientCardTokenSeeder::class,
            NursingCareSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
