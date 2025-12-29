<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'leave_date',
        'reason',
        'status',
    ];

    // Relationship to User
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
