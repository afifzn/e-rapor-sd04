<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Student::with('classroom')->orderBy('classroom_id')->orderBy('nama');

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->integer('classroom_id'));
        }

        if ($request->filled('kelas') && $request->string('kelas')->toString() !== 'ALL') {
            $kelas = $request->string('kelas')->toString();
            $query->whereHas('classroom', fn ($q) => $q->where('nama_kelas', $kelas));
        }

        if ($request->filled('search')) {
            $term = '%'.trim($request->string('search')->toString()).'%';
            $query->where(function ($q) use ($term) {
                $q->where('nama', 'like', $term)
                    ->orWhere('nisn', 'like', $term)
                    ->orWhere('nama_ortu', 'like', $term);
            });
        }

        if ($request->string('per_page')->toString() === 'ALL') {
            return response()->json(['data' => $query->get()]);
        }

        $perPage = max(1, min(100, $request->integer('per_page', 15)));

        return response()->json($query->paginate($perPage));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nisn' => ['required', 'string', 'max:20', 'unique:students,nisn'],
            'nama' => ['required', 'string', 'max:100', 'unique:students,nama'],
            'jk' => ['required', Rule::in(['L', 'P'])],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'nama_ortu' => ['required', 'string', 'max:100'],
            'status_rapor' => ['sometimes', Rule::in(['Proses Input', 'Siap Cetak'])],
        ]);

        $student = Student::create($data)->load('classroom');

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan.',
            'data' => $student,
        ], 201);
    }

    public function show(Student $student): JsonResponse
    {
        return response()->json([
            'data' => $student->load('classroom'),
        ]);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $data = $request->validate([
            'nisn' => ['sometimes', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($student->id)],
            'nama' => ['sometimes', 'string', 'max:100', Rule::unique('students', 'nama')->ignore($student->id)],
            'jk' => ['sometimes', Rule::in(['L', 'P'])],
            'classroom_id' => ['sometimes', 'exists:classrooms,id'],
            'nama_ortu' => ['sometimes', 'string', 'max:100'],
            'status_rapor' => ['sometimes', Rule::in(['Proses Input', 'Siap Cetak'])],
        ]);

        $student->update($data);

        return response()->json([
            'message' => 'Data siswa berhasil diperbarui.',
            'data' => $student->fresh('classroom'),
        ]);
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json([
            'message' => 'Data siswa berhasil dihapus.',
        ]);
    }
}
