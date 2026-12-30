<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToCompany;

class Company extends Model
{
    use HasFactory;

    public $timestamps = false;

    //use BelongsToCompany;

    protected $table = 'company';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Comp_UID',
        'Company_Name',
        'Company_Email',
        'Company_ID',
        'Company_Phone',
        'Company_Header',
        'Company_Sign_Name',
        'Company_Sign_Position',
        'Company_Website',
        'Company_Address',
        'Logo',
        'Language',
        'Created_Date',
        'Activation_Code',
        'Web_Url'
    ];
        
    /*public function users()
{
    return $this->belongsToMany(
        LoginDetail::class,
        'company_user',
        'company_id',
        'user_id',
        'id',
        'ID'
    );
}*/


public function users()
{
    return $this->hasMany(
        LoginDetail::class,
        'Employee_id',
        'Comp_UID'
    );
}

}
