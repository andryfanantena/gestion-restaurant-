<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FiltrerTablesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'zone_id' => ['sometimes', 'integer', 'exists:zones,id'],
            'capacite_min' => ['sometimes', 'integer', 'min:1'],
            'statut' => ['sometimes', 'string', 'in:libre,reservee,occupee,a_nettoyer,hors_service'],
            'actives_seulement' => ['sometimes', 'boolean'],
        ];
    }
}
