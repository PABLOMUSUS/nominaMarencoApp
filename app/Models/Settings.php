<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Settings extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'settings';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Salary',
        'Salary2',
        'TaxRate',
        'company_id'
    ];
        
}
