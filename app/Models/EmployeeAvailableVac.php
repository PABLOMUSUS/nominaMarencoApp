<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class EmployeeAvailableVac extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'employee_available_vac';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Emp_ID',
        'Value',
        'Dates',
        'Status',
        'company_id'
    ];
        
}
