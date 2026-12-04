<?php

namespace App\Models\Traits;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany()
    {
        // Filtrar automáticamente por empresa
        static::addGlobalScope('company', function (Builder $builder) {

            $companyId = Session::get('company_id');

            if (!$companyId) {
                $builder->whereRaw('1 = 0');
                return;
            }

            $builder->where(
                $builder->getModel()->getTable() . '.company_id',
                $companyId
            );
        });

        // Asignar empresa automáticamente
        static::creating(function ($model) {

            $companyId = Session::get('company_id');

            if (!$companyId) {
                throw ValidationException::withMessages([
                    'company_id' => 'No existe una empresa seleccionada.'
                ]);
            }

            $model->company_id = $companyId;
        });

        // Proteger company_id de modificaciones
        static::updating(function ($model) {

            if ($model->isDirty('company_id')) {
                throw ValidationException::withMessages([
                    'company_id' => 'No puedes modificar la empresa del registro.'
                ]);
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'ID');
    }
}