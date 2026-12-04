<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'branch';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'BranchName',
        'BranchAddress',
        'BranchPhone1',
        'BranchPhone2',
        'BranchEmail',
        'Status'
    ];
        
}
