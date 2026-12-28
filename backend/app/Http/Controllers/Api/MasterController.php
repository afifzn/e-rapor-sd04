<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterController extends Controller
{
    public function academicYears(): JsonResponse
    {
        return response()->json([
            'data' => AcademicYear::orderByDesc('is_active')->orderByDesc('tahun_ajaran')->get(),
        ]);
    }

    public function storeAcademicYear(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (! empty($data['is_active'])) {
            AcademicYear::query()->update(['is_active' => false]);
        }

        $year = AcademicYear::create($data);

        return response()->json(['message' => 'Tahun ajaran berhasil ditambahkan.', 'data' => $year], 201);
    }

    public function activateAcademicYear(AcademicYear $academicYear): JsonResponse
    {
        AcademicYear::query()->update(['is_active' => false]);
        $academicYear->update(['is_active' => true]);

        return response()->json(['message' => 'Tahun ajaran aktif diperbarui.', 'data' => $academicYear->fresh()]);
    }

    public function classrooms(): JsonResponse
    {
        return response()->json([
            'data' => Classroom::with('waliKelas:id,name,email,nip')
                ->withCount('students')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function storeClassroom(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:10', 'unique:classrooms,nama_kelas'],
            'fase' => ['required', 'string', 'size:1'],
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
            'kuota' => ['required', 'integer', 'min:1'],
        ]);

        $classroom = Classroom::create($data)->load('waliKelas:id,name,email,nip');

        return response()->json(['message' => 'Kelas berhasil ditambahkan.', 'data' => $classroom], 201);
    }

    public function updateClassroom(Request $request, Classroom $classroom): JsonResponse
    {
        $data = $request->validate([
            'nama_kelas' => ['sometimes', 'string', 'max:10', Rule::unique('classrooms', 'nama_kelas')->ignore($classroom->id)],
            'fase' => ['sometimes', 'string', 'size:1'],
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
            'kuota' => ['sometimes', 'integer', 'min:1'],
        ]);

        $classroom->update($data);

        return response()->json(['message' => 'Kelas berhasil diperbarui.', 'data' => $classroom->fresh('waliKelas:id,name,email,nip')]);
    }

    public function subjects(): JsonResponse
    {
        return response()->json([
            'data' => Subject::orderBy('id')->get(),
        ]);
    }

    public function storeSubject(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:15', 'unique:subjects,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:100'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $subject = Subject::create($data);

        return response()->json(['message' => 'Mata pelajaran berhasil ditambahkan.', 'data' => $subject], 201);
    }

    public function updateSubject(Request $request, Subject $subject): JsonResponse
    {
        $data = $request->validate([
            'kode_mapel' => ['sometimes', 'string', 'max:15', Rule::unique('subjects', 'kode_mapel')->ignore($subject->id)],
            'nama_mapel' => ['sometimes', 'string', 'max:100'],
            'kkm' => ['sometimes', 'integer', 'min:0', 'max:100'],
        ]);

        $subject->update($data);

        return response()->json(['message' => 'Mata pelajaran berhasil diperbarui.', 'data' => $subject->fresh()]);
    }

    public function destroySubject(Subject $subject): JsonResponse
    {
        $subject->delete();

        return response()->json(['message' => 'Mata pelajaran berhasil dihapus.']);
    }
}
