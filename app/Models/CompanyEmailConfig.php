<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class CompanyEmailConfig extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'company_email_config';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Company_Email',
        'Company_Email_Password',
        'Host_Server',
        'company_id'
    ];
        
}
