<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'student_id',  // Add student_id
        'payment_mode',
        'payment_date',
        'check_no',
        'bank_name',
        'branch_name',
        'amount',
        'remark',
    ];

    // Define the relationship with the Student model
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
