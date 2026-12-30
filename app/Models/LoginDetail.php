<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class LoginDetail extends Authenticatable
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'logindetail';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Employee_id',
        'Username',
        'Email',
        'Password',
        'Account_Type',
        'Status'
    ];
        
    protected $hidden = [
        'Password'
    ];

    // Indicar a Laravel que la contraseña está en la columna Password
    public function getAuthPassword()
    {
        return $this->Password;
    }

   /* public function companies()
{
    return $this->belongsToMany(
        Company::class,
        'company_user',
        'user_id',
        'company_id',
        'ID',
        'id'
    );
}*/

public function companies()
{
    return Company::whereHas('users', function ($query) {
        $query->where('Employee_id', $this->Employee_id);
    });
}

public function employee()
{
    return $this->belongsTo(Employee::class,'Employee_id','Employee_id');
}


public function company()
{
    return $this->belongsTo(
        Company::class,
        'company_id',
        'ID'
    );
}


}
