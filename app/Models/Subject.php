<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory;

    public const PERIODS = [
        'annual' => 'Anual',
        'trimester_1' => '1º Trimestre',
        'trimester_2' => '2º Trimestre',
        'trimester_3' => '3º Trimestre',
    ];

    protected $fillable = [
        'name',
        'code',
        'school_class_id',
        'teacher_id',
        'period',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
