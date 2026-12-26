<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre'        => 'sometimes|required|string|max:255',
            'category'     => 'sometimes|required|string|max:100',
            'cible'        => 'sometimes|required|string|max:100',
            'degre'        => 'sometimes|required|string|max:100',
            'urgence'      => 'sometimes|required|string|max:100',
            'texte'        => 'sometimes|required|string',
            'piece_jointe' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ];
    }
}