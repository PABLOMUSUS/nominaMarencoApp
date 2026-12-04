<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class SocialSecurity extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'social_security';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'SosCode',
        'Rate',
        'company_id'
    ];
        
}
