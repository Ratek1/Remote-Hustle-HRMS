<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    protected $fillable = [
        'employee_id',
        'review_start',
        'review_end',
        'rating',
        'comments',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}