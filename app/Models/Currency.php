<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Currency extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'currency';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Curreny',
        'Format',
        'Name',
        'Status',
        'company_id'
    ];
        
}
