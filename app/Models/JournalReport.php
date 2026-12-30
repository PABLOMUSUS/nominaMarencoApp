<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class JournalReport extends Model
{
    use HasFactory;

    public $timestamps = false;

    use BelongsToCompany;

    protected $table = 'journal_report';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Accounting_Code',
        'Account_Description',
        'company_id'
    ];
        
}
