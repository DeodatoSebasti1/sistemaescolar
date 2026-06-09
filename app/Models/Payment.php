<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pendente',
        'partial' => 'Parcial',
        'paid' => 'Pago',
        'overdue' => 'Em dívida',
    ];

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'reference_month',
        'due_date',
        'amount',
        'discount',
        'fine',
        'paid_amount',
        'status',
        'paid_at',
        'receipt_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'fine' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function getBalanceAttribute(): float
    {
        return (float) $this->amount - (float) $this->discount + (float) $this->fine - (float) $this->paid_amount;
    }
}
