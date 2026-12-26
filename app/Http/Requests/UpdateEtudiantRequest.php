<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEtudiantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'sometimes|required|string|max:255',
            'first_name' => 'sometimes|required|string|max:255',
            'gender'     => 'sometimes|required|in:homme,femme',
            'promotion'  => 'sometimes|required|string|max:100',
            'email'      => [
                'sometimes',
                'required',
                'email',
                Rule::unique('etudiants', 'email')->ignore($this->route('etudiant')),
            ],
            'password'   => 'sometimes|required|string|min:8|confirmed',
        ];
    }
}