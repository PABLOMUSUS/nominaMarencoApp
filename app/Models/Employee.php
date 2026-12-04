<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'employee';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Employee_id',
        'Emp_ID',
        'Firsname',
        'Lastname',
        'Gender',
        'Nationality',
        'City',
        'Address',
        'License',
        'Marital',
        'Kids',
        'HireDate',
        'ExitDate',
        'PaymentType',
        'SocialSecurity',
        'Association',
        'IncomeTax',
        'Salary',
        'Currency',
        'Branch',
        'Department',
        'Position',
        'Email',
        'Image',
        'Vacation',
        'AccountNumber',
        'Status',
        'Created_Date'
    ];
        
}
