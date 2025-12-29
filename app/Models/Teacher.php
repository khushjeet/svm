<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'joining_date',
        'password',
        'mobile_number',
        'gender',
        'designation',
        'class',
        'dob',
        'qualifications',
        'profile_image',
        'doc',
    ];


    public function userDetails()
    {
        return $this->belongsTo(User::class, 'teacher_id', 'id');
    }

    public function todayAttendance()
{
    return $this->hasOne(TeacherAttendance::class)
                ->whereDate('marked_at', today());
}
public function user()
{
    return $this->belongsTo(User::class);
}


}
