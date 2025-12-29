<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableAssignment extends Model
{
    protected $fillable = ['teacher_id', 'class_id', 'subject_id', 'time_slot_id', 'day'];

    public function teacher() {
        return $this->belongsTo(Teacher::class);
    }

    public function class() {
        return $this->belongsTo(Sclass::class, 'class_id');
    }

    public function subject() {
        return $this->belongsTo(Subject::class);
    }

    public function timeSlot() {
        return $this->belongsTo(TimeSlot::class);
    }
}
