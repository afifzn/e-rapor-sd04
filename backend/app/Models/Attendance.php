<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'academic_year_id', 'sakit', 'izin', 'alpha', 'catatan_wali'])]
class Attendance extends Model
{
    protected function casts(): array
    {
        return [
            'sakit' => 'integer',
            'izin' => 'integer',
            'alpha' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
