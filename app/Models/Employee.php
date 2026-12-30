<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Employee extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'employee';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Employee_id',
        'Emp_ID',
        'Firstname',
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
        'Created_Date',
        'company_id'
    ];
 
    
    public function association()
    {
        return $this->belongsTo(Association::class,'Association','ID');
    }

    public function socialSecurity()
    {
        return $this->belongsTo(SocialSecurity::class,'SocialSecurity','ID');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class,'Currency','ID');
    }

    public function loginDetail()
    {
        return $this->hasOne(LoginDetail::class,'Employee_id','Employee_id');
    }
}
