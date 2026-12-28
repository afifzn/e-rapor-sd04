<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_id',
    'subject_id',
    'academic_year_id',
    'formatif',
    'uts',
    'uas',
    'nilai_akhir',
    'predikat',
    'deskripsi',
])]
class Grade extends Model
{
    protected function casts(): array
    {
        return [
            'formatif' => 'float',
            'uts' => 'float',
            'uas' => 'float',
            'nilai_akhir' => 'float',
        ];
    }

    public static function calculateResult(float $formatif, float $uts, float $uas, string $namaMapel): array
    {
        $nilaiAkhir = round(($formatif * 0.3) + ($uts * 0.3) + ($uas * 0.4), 1);

        if ($nilaiAkhir >= 90) {
            return [
                'nilai_akhir' => $nilaiAkhir,
                'predikat' => 'A',
                'deskripsi' => "Sangat baik dalam memahami seluruh materi {$namaMapel}.",
            ];
        }
        if ($nilaiAkhir >= 80) {
            return [
                'nilai_akhir' => $nilaiAkhir,
                'predikat' => 'B',
                'deskripsi' => "Baik dalam menguasai konsep dasar {$namaMapel}.",
            ];
        }
        if ($nilaiAkhir >= 70) {
            return [
                'nilai_akhir' => $nilaiAkhir,
                'predikat' => 'C',
                'deskripsi' => "Cukup memahami materi {$namaMapel}, perlu latihan rutin.",
            ];
        }

        return [
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => 'D',
            'deskripsi' => "Perlu bimbingan khusus pada mata pelajaran {$namaMapel}.",
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
