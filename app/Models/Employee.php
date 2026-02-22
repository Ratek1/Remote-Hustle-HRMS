<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'department_id',
        'job_title',
        'status',
        'employment_history',
        'id_card',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}