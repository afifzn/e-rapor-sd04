<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $yearId = $request->integer('academic_year_id')
            ?: AcademicYear::where('is_active', true)->value('id');

        $query = Attendance::with(['student.classroom', 'academicYear'])
            ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId));

        if ($request->filled('classroom_id')) {
            $classroomId = $request->integer('classroom_id');
            $query->whereHas('student', fn ($q) => $q->where('classroom_id', $classroomId));
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->integer('student_id'));
        }

        if ($request->string('per_page')->toString() === 'ALL') {
            return response()->json(['data' => $query->get()]);
        }

        $perPage = max(1, min(100, $request->integer('per_page', 15)));

        return response()->json($query->paginate($perPage));
    }

    public function upsert(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'sakit' => ['required', 'integer', 'min:0'],
            'izin' => ['required', 'integer', 'min:0'],
            'alpha' => ['required', 'integer', 'min:0'],
            'catatan_wali' => ['nullable', 'string'],
        ]);

        $yearId = $validated['academic_year_id']
            ?? AcademicYear::where('is_active', true)->value('id');

        if (! $yearId) {
            return response()->json(['message' => 'Tidak ada tahun ajaran aktif.'], 422);
        }

        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'academic_year_id' => $yearId,
            ],
            [
                'sakit' => $validated['sakit'],
                'izin' => $validated['izin'],
                'alpha' => $validated['alpha'],
                'catatan_wali' => $validated['catatan_wali'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Data absensi berhasil disimpan.',
            'data' => $attendance->load(['student', 'academicYear']),
        ]);
    }
}
