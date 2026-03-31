<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::when($search, function ($query, $search) {
                        return $query->where('name', 'like', '%' . $search . '%')
                                    ->orWhere('nisn', 'like', '%' . $search . '%');
                    })
                    ->latest()
                    ->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:students,nisn',
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'address' => 'nullable|string',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nisn' => 'required|unique:students,nisn,' . $student->id,
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'address' => 'nullable|string',
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    /**
     * Import students from a CSV file. Accepts CSV/XLSX.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xls,xlsx',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        Log::info('Student import requested', [
            'originalName' => $file->getClientOriginalName(),
            'extension' => $ext,
            'size' => $file->getSize(),
            'mime' => $file->getMimeType(),
            'isValid' => $file->isValid(),
        ]);

        $rows = [];

        // For CSV/TXT, use direct parsing
        if (in_array($ext, ['csv', 'txt'])) {
            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                Log::error('Student import failed to open CSV file');
                return redirect()->route('students.index')->with('error', 'Gagal membuka file.');
            }
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
            Log::info('Student import parsed csv', ['rows' => count($rows), 'preview' => array_slice($rows, 0, 5)]);
        }
        // If maatwebsite/excel is available for XLSX, use it
        elseif (class_exists(\Maatwebsite\Excel\Excel::class)) {
            try {
                Log::info('Student import using maatwebsite/excel for XLSX');
                $import = new \App\Imports\StudentImport();
                \Maatwebsite\Excel\Facades\Excel::import($import, $file);
                return redirect()->route('students.index')->with('success', $import->getSummary());
            } catch (\Throwable $e) {
                Log::error('Student import failed (excel)', ['error' => $e->getMessage()]);
                return redirect()->route('students.index')->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
            }
        }
        else {
            return redirect()->route('students.index')->with('error', 'Format file tidak didukung. Untuk XLSX tanpa paket excel, gunakan CSV. Atau instal paket "maatwebsite/excel".');
        }

        if (count($rows) === 0) {
            return redirect()->route('students.index')->with('error', 'File kosong atau format tidak dikenali.');
        }

        // normalize header and strip BOM on first column if present
        $rawHeader = $rows[0];
        if (isset($rawHeader[0])) {
            // remove UTF-8 BOM if present
            $rawHeader[0] = preg_replace('/\xEF\xBB\xBF/', '', $rawHeader[0]);
        }
        $header = array_map('trim', array_map('strtolower', $rawHeader));
        $expected = ['nisn', 'name', 'class', 'gender', 'address'];
        $missing = array_diff($expected, $header);
        if (!empty($missing)) {
            $msg = 'Header tidak sesuai. Kolom yang hilang: ' . implode(', ', $missing) . '. Gunakan template yang disediakan.';
            Log::warning('Student import header mismatch', ['header' => $header, 'missing' => $missing]);
            return redirect()->route('students.index')->with('error', $msg);
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            // normalize row to associative using header keys
            $data = [];
            foreach ($header as $idx => $key) {
                $data[$key] = isset($row[$idx]) ? trim($row[$idx]) : '';
            }

            $nisn = $data['nisn'] ?? '';
            $name = $data['name'] ?? '';
            $class = $data['class'] ?? '';
            $gender = $data['gender'] ?? '';
            $address = $data['address'] ?? '';

            if (empty($nisn) || empty($name)) {
                $skipped++;
                continue;
            }

            if (!in_array($gender, ['Laki-laki', 'Perempuan'])) {
                $g = strtolower($gender);
                if (in_array($g, ['l', 'laki', 'laki-laki'])) $gender = 'Laki-laki';
                elseif (in_array($g, ['p', 'perempuan'])) $gender = 'Perempuan';
                else $gender = 'Laki-laki';
            }

            $student = Student::where('nisn', $nisn)->first();
            if ($student) {
                $student->update([
                    'name' => $name,
                    'class' => $class,
                    'gender' => $gender,
                    'address' => $address,
                ]);
                $updated++;
            } else {
                Student::create([
                    'nisn' => $nisn,
                    'name' => $name,
                    'class' => $class,
                    'gender' => $gender,
                    'address' => $address,
                ]);
                $created++;
            }
        }

        $message = "Import selesai. Dibuat: {$created}, Diperbarui: {$updated}, Dilewati: {$skipped}.";
        Log::info('Student import finished', ['created' => $created, 'updated' => $updated, 'skipped' => $skipped]);
        return redirect()->route('students.index')->with('success', $message);
    }
}