<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\FeeStructure;

class FeeStructureSeeder extends Seeder
{
    public function run()
    {
        FeeStructure::create([
            'class_id' => 1,
            'academic_year_id' => 1,
            'fee_type_id' => 1,
            'april' => 500, 'may' => 500, 'june' => 500, 'july' => 500,
            'august' => 500, 'september' => 500, 'october' => 500, 'november' => 500,
            'december' => 500, 'january' => 500, 'february' => 500, 'march' => 500
        ]);
    }
}

