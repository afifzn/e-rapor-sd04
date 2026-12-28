<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function summary(): JsonResponse
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $activeYear?->id;

        $totalStudents = Student::count();
        $readyStudents = Student::where('status_rapor', 'Siap Cetak')->count();
        $totalClassrooms = Classroom::count();
        $totalSubjects = Subject::count();

        $subjectAverages = Subject::query()
            ->leftJoin('grades', function ($join) use ($yearId) {
                $join->on('subjects.id', '=', 'grades.subject_id');
                if ($yearId) {
                    $join->where('grades.academic_year_id', '=', $yearId);
                }
            })
            ->select(
                'subjects.id',
                'subjects.kode_mapel',
                'subjects.nama_mapel',
                'subjects.kkm',
                DB::raw('ROUND(COALESCE(AVG(grades.nilai_akhir), 0), 1) as rata_rata')
            )
            ->groupBy('subjects.id', 'subjects.kode_mapel', 'subjects.nama_mapel', 'subjects.kkm')
            ->orderBy('subjects.id')
            ->get();

        $gradeDistQuery = Grade::query();
        if ($yearId) {
            $gradeDistQuery->where('academic_year_id', $yearId);
        }
        $predikatDistribution = $gradeDistQuery
            ->select('predikat', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('predikat')
            ->pluck('jumlah', 'predikat');

        $attendanceQuery = Attendance::query();
        if ($yearId) {
            $attendanceQuery->where('academic_year_id', $yearId);
        }
        $attendanceTotals = $attendanceQuery
            ->selectRaw('COALESCE(SUM(sakit), 0) as sakit, COALESCE(SUM(izin), 0) as izin, COALESCE(SUM(alpha), 0) as alpha')
            ->first();

        return response()->json([
            'active_year' => $activeYear,
            'stats' => [
                'total_siswa' => $totalStudents,
                'siap_cetak' => $readyStudents,
                'proses_input' => max(0, $totalStudents - $readyStudents),
                'persentase_siap_cetak' => $totalStudents > 0 ? round(($readyStudents / $totalStudents) * 100, 1) : 0,
                'total_rombel' => $totalClassrooms,
                'total_mapel' => $totalSubjects,
            ],
            'subject_averages' => $subjectAverages,
            'predikat_distribution' => [
                'A' => (int) ($predikatDistribution['A'] ?? 0),
                'B' => (int) ($predikatDistribution['B'] ?? 0),
                'C' => (int) ($predikatDistribution['C'] ?? 0),
                'D' => (int) ($predikatDistribution['D'] ?? 0),
            ],
            'attendance_totals' => [
                'sakit' => (int) ($attendanceTotals->sakit ?? 0),
                'izin' => (int) ($attendanceTotals->izin ?? 0),
                'alpha' => (int) ($attendanceTotals->alpha ?? 0),
            ],
        ]);
    }
}
