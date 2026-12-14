<?php

namespace Database\Seeders;

use App\Enums\PatientStatus;
use App\Models\Facility;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * @var array<int, string>
     */
    private const FIRST_NAMES = [
        'Awa',
        'Aminata',
        'Aïcha',
        'Adjoua',
        'Fatou',
        'Kadiatou',
        'Mariam',
        'Nadia',
        'Nafi',
        'Zeinab',
        'Koffi',
        'Kouadio',
        'Yao',
        'Konan',
        'Bamba',
        'Mamadou',
        'Souleymane',
        'Ahou',
        'Sita',
        'Assana',
    ];

    /**
     * @var array<int, string>
     */
    private const LAST_NAMES = [
        'Konan',
        'Traoré',
        'Kouassi',
        'Coulibaly',
        'Ouattara',
        'Kouamé',
        'Diarra',
        'Bamba',
        'Soro',
        'N\'Guessan',
        'Kone',
        'Tuo',
        'Gnon',
        'Yao',
        'Dagnogo',
        'N\'Dri',
        'Fofana',
        'Zoumana',
        'Cissé',
        'Diabaté',
    ];

    /**
     * @var array<int, string>
     */
    private const PHONE_PREFIXES = ['01', '05', '07'];

    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create([
            'name' => 'Clinique Demo',
            'code' => 'FAC-DEMO',
        ]);

        for ($index = 1; $index <= 1000; $index++) {
            Patient::query()->create([
                'facility_id' => $facility->id,
                'patient_number' => sprintf('PAT-CI-%04d', $index),
                'first_name' => self::FIRST_NAMES[($index - 1) % count(self::FIRST_NAMES)],
                'last_name' => self::LAST_NAMES[($index - 1) % count(self::LAST_NAMES)],
                'phone' => $this->makePhoneNumber($index),
                'birth_date' => $this->makeBirthDate($index),
                'sex' => $index % 2 === 0 ? 'M' : 'F',
                'status' => $this->makeStatus($index),
            ]);
        }
    }

    private function makePhoneNumber(int $index): string
    {
        $prefix = self::PHONE_PREFIXES[($index - 1) % count(self::PHONE_PREFIXES)];

        return sprintf('%s%08d', $prefix, $index);
    }

    private function makeBirthDate(int $index): string
    {
        $year = 1946 + (($index - 1) % 63);
        $month = (($index - 1) % 12) + 1;
        $day = (($index - 1) % 28) + 1;

        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    private function makeStatus(int $index): string
    {
        return match (($index - 1) % 3) {
            0 => PatientStatus::Actif->value,
            1 => PatientStatus::AVerifier->value,
            default => PatientStatus::Inactif->value,
        };
    }
}
