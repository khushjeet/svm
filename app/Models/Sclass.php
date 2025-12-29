<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sclass extends Model
{
    /** @use HasFactory<\Database\Factories\SclassFactory> */
    use HasFactory;

    protected $fillable = [
        'class_name_in_words',
        'class_name_in_number',
        'class_code',
        'no_of_students',
        'no_of_subject',
    ];

    // In Sclass.php
public function fees()
{
    return $this->hasMany(\App\Models\FeeStructure::class, 'class_id');
}

}
