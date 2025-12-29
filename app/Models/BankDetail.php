<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankDetail extends Model
{
    protected $fillable = [
        'student_id',
        'account_number',
        'account_holder_name',
        'ifsc_code',
        'relation_with_acc_holder',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
