<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'settings';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Salary',
        'Salary2',
        'TaxRate'
    ];
        
}
