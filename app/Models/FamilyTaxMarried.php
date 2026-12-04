<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class FamilyTaxMarried extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'family_tax_married';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Married',
        'Married_Value',
        'company_id'
    ];
        
}
