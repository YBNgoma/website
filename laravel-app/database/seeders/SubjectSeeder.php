<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'English Language', 'code' => 'ENGL'],
            ['name' => 'isiZulu', 'code' => 'ZULU'],
            ['name' => 'Combined Science', 'code' => 'COMS'],
            ['name' => 'Biology', 'code' => 'BIOL'],
            ['name' => 'Physics', 'code' => 'PHYS'],
            ['name' => 'Chemistry', 'code' => 'CHEM'],
            ['name' => 'Business Studies', 'code' => 'BUSS'],
            ['name' => 'Principles of Accounts', 'code' => 'ACCT'],
            ['name' => 'Economics', 'code' => 'ECON'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['code' => $subject['code']],
                ['name' => $subject['name']]
            );
        }
    }
}
