<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_mapel', 'nama_mapel', 'kkm'])]
class Subject extends Model
{
    protected function casts(): array
    {
        return [
            'kkm' => 'integer',
        ];
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }
}
