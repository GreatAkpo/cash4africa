<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IdType;

class IdTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            "Driver's Licence",
            'National ID Card',
            'International Passport',
            'Employment ID',
        ];

        foreach ($types as $name) {
            IdType::firstOrCreate(['name' => $name]);
        }
    }
}
