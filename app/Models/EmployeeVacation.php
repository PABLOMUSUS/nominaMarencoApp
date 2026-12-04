<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeVacation extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'employee_vacation';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Emp_ID',
        'PaymentTypes',
        'Days_Asked',
        'Enjoy_Date',
        'VDates',
        'Status'
    ];
        
}
