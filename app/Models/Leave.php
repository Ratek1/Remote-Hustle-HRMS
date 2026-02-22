<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_type',
        'status',
        'start_date',
        'end_date',
        'days_requested',
        'notes',
    ];

    // Relationship to Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}