<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'employee_id', 'program_name', 'skill', 'training_date', 'status', 'remarks'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}