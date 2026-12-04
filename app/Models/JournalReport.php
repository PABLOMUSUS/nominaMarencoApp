<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalReport extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'journal_report';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Accounting_Code',
        'Account_Description'
    ];
        
}
