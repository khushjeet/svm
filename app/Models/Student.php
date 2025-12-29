<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'admission_number',
        'admission_date',
        'roll_number',
        'first_name',
        'last_name',
        'class',
        'sclass_id',
        'religion',
        'category',
        'primary_contact_number',
        'caste',
        'mother_tongue',
        'profile_image',
        'dob',
        'gender',
        'blood_group',
        'father_name',
        'father_email',
        'father_mobile_number',
        'father_occupation',
        'mother_name',
        'mother_email',
        'mother_mobile_number',
        'mother_occupation',
        'permanent_address',
        'current_address',
    ];

    function parent_informations(){
        return $this->hasMany(ParentInformation::class);
    }

    function address(){
        return $this->hasManyThrough(Address::class,ParentInformation::class);
    }


    public function studentFees()
{
    return $this->hasMany(StudentFee::class, 'student_id');
}

// If you want to access FeeStructures directly from Student:
public function feeStructures()
{
    return $this->hasManyThrough(FeeStructure::class, StudentFee::class, 'student_id', 'id', 'id', 'fee_structure_id');
}

public function fees()
{
    return $this->hasMany(\App\Models\StudentFee::class);
}


public function bankDetail()
{
    return $this->hasOne(BankDetail::class);
}

public function userDetail(){
    return $this->hasOne(User::class, 'student_id');
}

// app/Models/Student.php

public function class()
{
    return $this->belongsTo(\App\Models\Sclass::class, 'class_id');
}


public function sclass()
{
    return $this->belongsTo(Sclass::class, 'sclass_id');
}


// optional helper accessor (avoids name collision)
public function getClassNameAttribute()
{
    // returns class name string coming either from DB column 'class' or the related sclass
    return $this->attributes['class'] ?? $this->sclass?->class_name_in_words;
}


}
