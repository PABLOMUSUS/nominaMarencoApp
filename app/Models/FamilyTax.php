<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class FamilyTax extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'family_tax';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'kids_nos',
        'Kid_Value',
        'company_id'
    ];
        
}
