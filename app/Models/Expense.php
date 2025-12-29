<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'amount'];

    public function images()
    {
        return $this->hasMany(ExpenseImage::class);
    }
}
