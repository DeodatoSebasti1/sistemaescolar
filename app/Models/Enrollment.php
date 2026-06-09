<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;

    public const STATUSES = [
        'active' => 'Ativa',
        'pending' => 'Pendente',
        'transferred' => 'Transferida',
        'cancelled' => 'Cancelada',
        'completed' => 'Concluída',
    ];

    protected $fillable = [
        'student_id',
        'school_class_id',
        'academic_year_id',
        'status',
        'enrolled_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'date',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
