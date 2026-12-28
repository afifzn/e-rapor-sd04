<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $yearId = $request->integer('academic_year_id')
            ?: AcademicYear::where('is_active', true)->value('id');

        $query = Grade::with(['student.classroom', 'subject', 'academicYear'])
            ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId));

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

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
            'subject_id' => ['required', 'exists:subjects,id'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'formatif' => ['required', 'numeric', 'min:0', 'max:100'],
            'uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'uas' => ['required', 'numeric', 'min:0', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $yearId = $validated['academic_year_id']
            ?? AcademicYear::where('is_active', true)->value('id');

        if (! $yearId) {
            return response()->json(['message' => 'Tidak ada tahun ajaran aktif.'], 422);
        }

        $subject = Subject::findOrFail($validated['subject_id']);
        $calc = Grade::calculateResult(
            (float) $validated['formatif'],
            (float) $validated['uts'],
            (float) $validated['uas'],
            $subject->nama_mapel
        );

        $grade = Grade::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'subject_id' => $validated['subject_id'],
                'academic_year_id' => $yearId,
            ],
            [
                'formatif' => $validated['formatif'],
                'uts' => $validated['uts'],
                'uas' => $validated['uas'],
                'nilai_akhir' => $calc['nilai_akhir'],
                'predikat' => $calc['predikat'],
                'deskripsi' => ($validated['deskripsi'] ?? null) ?: $calc['deskripsi'],
            ]
        );

        $this->syncStudentStatus((int) $validated['student_id'], (int) $yearId);

        return response()->json([
            'message' => 'Nilai berhasil disimpan.',
            'data' => $grade->load(['student', 'subject']),
        ]);
    }

    public function bulkUpsert(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'grades' => ['required', 'array', 'min:1'],
            'grades.*.student_id' => ['required', 'exists:students,id'],
            'grades.*.subject_id' => ['required', 'exists:subjects,id'],
            'grades.*.formatif' => ['required', 'numeric', 'min:0', 'max:100'],
            'grades.*.uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'grades.*.uas' => ['required', 'numeric', 'min:0', 'max:100'],
            'grades.*.deskripsi' => ['nullable', 'string'],
        ]);

        $yearId = $validated['academic_year_id']
            ?? AcademicYear::where('is_active', true)->value('id');

        if (! $yearId) {
            return response()->json(['message' => 'Tidak ada tahun ajaran aktif.'], 422);
        }

        $subjects = Subject::pluck('nama_mapel', 'id');
        $touchedStudents = [];

        DB::transaction(function () use ($validated, $yearId, $subjects, &$touchedStudents) {
            foreach ($validated['grades'] as $row) {
                $namaMapel = $subjects[$row['subject_id']] ?? 'Mata Pelajaran';
                $calc = Grade::calculateResult(
                    (float) $row['formatif'],
                    (float) $row['uts'],
                    (float) $row['uas'],
                    $namaMapel
                );

                Grade::updateOrCreate(
                    [
                        'student_id' => $row['student_id'],
                        'subject_id' => $row['subject_id'],
                        'academic_year_id' => $yearId,
                    ],
                    [
                        'formatif' => $row['formatif'],
                        'uts' => $row['uts'],
                        'uas' => $row['uas'],
                        'nilai_akhir' => $calc['nilai_akhir'],
                        'predikat' => $calc['predikat'],
                        'deskripsi' => ($row['deskripsi'] ?? null) ?: $calc['deskripsi'],
                    ]
                );

                $touchedStudents[(int) $row['student_id']] = true;
            }
        });

        foreach (array_keys($touchedStudents) as $studentId) {
            $this->syncStudentStatus($studentId, (int) $yearId);
        }

        return response()->json([
            'message' => count($validated['grades']).' data nilai berhasil disimpan.',
        ]);
    }

    private function syncStudentStatus(int $studentId, int $yearId): void
    {
        $totalSubjects = Subject::count();
        $gradedCount = Grade::where('student_id', $studentId)
            ->where('academic_year_id', $yearId)
            ->count();

        if ($totalSubjects > 0) {
            Student::where('id', $studentId)->update([
                'status_rapor' => $gradedCount >= $totalSubjects ? 'Siap Cetak' : 'Proses Input',
            ]);
        }
    }
}
