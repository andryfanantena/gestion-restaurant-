<?php

namespace App\Http\Requests;

use App\Enums\StatutTable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateStatutTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Adapter selon votre système de permissions (Policies / Gates / rôles staff).
        return true;
    }

    public function rules(): array
    {
        return [
            'statut' => ['required', new Enum(StatutTable::class)],
            'raison' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'statut.required' => 'Le nouveau statut est obligatoire.',
            'statut.enum' => 'Le statut fourni n\'est pas un état valide du cycle de vie de la table.',
        ];
    }
}
