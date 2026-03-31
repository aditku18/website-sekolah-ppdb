<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$students = \App\Models\Student::all();
$subjects = \App\Models\Subject::all();

echo "Students: " . $students->count() . "\n";
echo "Subjects: " . $subjects->count() . "\n";
echo "\nStudents:\n";
foreach($students as $s) {
    echo "  - " . $s->nisn . ": " . $s->name . "\n";
}
echo "\nSubjects:\n";
foreach($subjects as $s) {
    echo "  - " . $s->name . "\n";
}
