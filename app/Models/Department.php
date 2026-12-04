<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Department extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'department';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'DepartmentName',
        'DepartmentDesc',
        'Status',
        'Created_Date',
        'company_id'
    ];
        
}
