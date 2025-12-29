<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeStructure extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sclass_id',
        'academic_year_id',
        'fee_type',      // keep as-is (you used 'fee_types' in your model)
        'location_size',  // <- new
        'april', 'may', 'june', 'july', 'august', 'september',
        'october', 'november', 'december', 'january', 'february', 'march'
    ];
    

    /**
     * Normalize location_size input: trim and convert empty string to null.
     */
    public function setLocationSizeAttribute($value)
    {
        $this->attributes['location_size'] = $value !== null ? trim($value) : null;
        if ($this->attributes['location_size'] === '') {
            $this->attributes['location_size'] = null;
        }
    }

    /**
     * Optional accessor: show a dash when value is null/empty.
     * Uncomment if you prefer this behavior in templates:
     */
    // public function getLocationSizeAttribute($value)
    // {
    //     return $value ?: '—';
    // }

    public function sclass()
    {
        return $this->belongsTo(SClass::class, 'sclass_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    // ✅ Relationship to StudentFee
    public function studentFees()
    {
        return $this->hasMany(StudentFee::class, 'fee_structure_id');
    }
}

