<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'employee_id',
        'basic_salary',
        'allowances',
        'deductions',
        'net_salary',
        'pay_date',
    ];

    // Relationship to Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}