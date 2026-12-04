<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Vacation extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'vacation';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Vacation_Code',
        'Vacation_Day',
        'company_id'
    ];
        
}
