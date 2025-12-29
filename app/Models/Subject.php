<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
    'subject_code', 'subject', 'class_name_in_words', 'class_name_in_number', 'session'
];

}
