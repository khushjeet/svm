<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'student_id',
        'admission_number',
        'created_by',
        'fees',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'fees' => 'array',
        'total_amount' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
