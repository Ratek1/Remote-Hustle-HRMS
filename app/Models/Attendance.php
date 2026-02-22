<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'employee_id',
        'date',
        'time_in',
        'time_out',
        'hours_worked',
    ];

    // Relationship to Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // Optional: calculate hours worked automatically
    public function setTimeOutAttribute($value)
    {
        $this->attributes['time_out'] = $value;

        if ($this->time_in && $value) {
            $in = strtotime($this->time_in);
            $out = strtotime($value);
            $this->attributes['hours_worked'] = round(($out - $in) / 3600, 2);
        }
    }
}