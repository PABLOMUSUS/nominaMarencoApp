<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Branch extends Model
{
    use HasFactory;

    public $timestamps = false;
    
    use BelongsToCompany;

    protected $table = 'branch';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'BranchName',
        'BranchAddress',
        'BranchPhone1',
        'BranchPhone2',
        'BranchEmail',
        'Status',
        'Created_Date',
        'company_id'
    ];
        
}
