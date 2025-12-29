<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'student_id',
        'fee_structure_id',
        'class',
        'fee_type',
        'location_size',  // 🆕 Added this field
        'amount',
        'status',
        'month',
        'payment_mode',
        'bank_name',
        'branch',
        'check_no',
        'remark',
    ];

    /**
     * Mutator: automatically trims and normalizes location_size
     */
    public function setLocationSizeAttribute($value)
    {
        $this->attributes['location_size'] = $value !== null ? trim($value) : null;
        if ($this->attributes['location_size'] === '') {
            $this->attributes['location_size'] = null;
        }
    }

    // 🔗 Relationships
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class, 'fee_structure_id');
    }
}
