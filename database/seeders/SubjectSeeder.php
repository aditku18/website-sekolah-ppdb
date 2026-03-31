<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run()
    {
        Subject::create(['name' => 'Matematika', 'teacher_name' => 'Guru Matematika']);
        Subject::create(['name' => 'Bahasa Indonesia', 'teacher_name' => 'Guru Bahasa Indonesia']);
        Subject::create(['name' => 'Bahasa Inggris', 'teacher_name' => 'Guru Bahasa Inggris']);
        Subject::create(['name' => 'IPA', 'teacher_name' => 'Guru IPA']);
        Subject::create(['name' => 'IPS', 'teacher_name' => 'Guru IPS']);
    }
}
