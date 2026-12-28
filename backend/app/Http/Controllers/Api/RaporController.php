<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\SchoolSetting;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function show(Request $request, Student $student): JsonResponse
    {
        $yearId = $request->integer('academic_year_id');
        $academicYear = $yearId
            ? AcademicYear::find($yearId)
            : AcademicYear::where('is_active', true)->first();

        if (! $academicYear) {
            return response()->json(['message' => 'Tahun ajaran tidak ditemukan.'], 404);
        }

        $student->load('classroom.waliKelas:id,name,nip,email');

        $grades = Grade::with('subject')
            ->where('student_id', $student->id)
            ->where('academic_year_id', $academicYear->id)
            ->orderBy('subject_id')
            ->get();

        $attendance = Attendance::where('student_id', $student->id)
            ->where('academic_year_id', $academicYear->id)
            ->first();

        $average = $grades->count() > 0 ? round((float) $grades->avg('nilai_akhir'), 1) : 0;

        return response()->json([
            'school' => SchoolSetting::first(),
            'academic_year' => $academicYear,
            'student' => $student,
            'grades' => $grades,
            'attendance' => $attendance,
            'summary' => [
                'jumlah_mapel' => $grades->count(),
                'rata_rata' => $average,
                'status_rapor' => $student->status_rapor,
            ],
        ]);
    }
}
