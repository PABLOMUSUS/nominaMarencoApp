<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyTax extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'family_tax';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'kids_nos',
        'Kid_Value'
    ];
        
}
