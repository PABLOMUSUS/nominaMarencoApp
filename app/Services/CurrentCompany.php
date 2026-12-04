<?php

namespace App\Services;

use App\Models\Company;

class CurrentCompany
{
    public function id(): ?int
    {
        $id = session('company_id');

        return $id ? (int) $id : null;
    }

    public function get(): ?Company
    {
        $id = $this->id();

        if (!$id) {
            return null;
        }

        return Company::find($id);
    }

    public function set(Company $company): void
    {
        session(['company_id' => $company->id]);
    }

    public function clear(): void
    {
        session()->forget('company_id');
    }
}