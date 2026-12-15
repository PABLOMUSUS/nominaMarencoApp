<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Earning extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'earning';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Emp_ID',
        'Bonus',
        'Comission',
        'Allowance',
        'OtherEarning',
        'ExtraHour1',
        'ExtraHour2',
        'Ordinary',
        'Exchange_Rate',
        'Loan',
        'Assessment',
        'OtherDeduction',
        'NetPay',
        'GrossSalary',
        'Tax',
        'BasicSalary',
        'PaymentType',
        'Dates',
        'EndDate',
        'Status',
        'DateCount',
        'company_id'
      ];
        
      // Relación con empleado
    public function employee()
    {
        return $this->belongsTo(Employee::class,'Emp_ID','Emp_ID');
    }


}
