<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Association extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'association';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Association_code',
        'Association_rate',
        'company_id'
    ];
        
}
