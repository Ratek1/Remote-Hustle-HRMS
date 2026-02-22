<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'employee_id', 
        'loan_amount', 
        'repayment_period',   
        'monthly_deduction', 
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}