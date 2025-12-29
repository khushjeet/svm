<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'guardian_name',
        'child_name',
        'mobile_number',
        'whatsapp_number',
        'child_age',
        'guardian_email',
        'message',
    ];
}
