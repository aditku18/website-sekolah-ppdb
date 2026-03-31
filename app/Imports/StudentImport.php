<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentImport implements ToModel, WithHeadingRow
{
    public int $created = 0;
    public int $updated = 0;
    public int $skipped = 0;

    public function getSummary(): string
    {
        return "Import selesai. Dibuat: {$this->created}, Diperbarui: {$this->updated}, Dilewati: {$this->skipped}.";
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $nisn = trim($row['nisn'] ?? '');
        $name = trim($row['name'] ?? '');

        if (empty($nisn) || empty($name)) {
            $this->skipped++;
            return null;
        }

        $gender = $row['gender'] ?? '';
        $gender = trim($gender);
        if (!in_array($gender, ['Laki-laki', 'Perempuan'])) {
            $g = strtolower($gender);
            if (in_array($g, ['l', 'laki', 'laki-laki'])) $gender = 'Laki-laki';
            elseif (in_array($g, ['p', 'perempuan'])) $gender = 'Perempuan';
            else $gender = 'Laki-laki';
        }

        $model = Student::updateOrCreate(
            ['nisn' => $nisn],
            [
                'name' => $name,
                'class' => $row['class'] ?? '',
                'gender' => $gender,
                'address' => $row['address'] ?? '',
            ]
        );

        if ($model->wasRecentlyCreated) $this->created++;
        else $this->updated++;

        return $model;
    }
}
