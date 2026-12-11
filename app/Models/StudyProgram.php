<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyProgram extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'slug',
        'degree',
        'level',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
