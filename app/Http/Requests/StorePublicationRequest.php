<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Convertit les noms d'Angular vers les colonnes de la table
    protected function prepareForValidation(): void
    {
        $this->merge([
            'cible'   => $this->input('cible') ?? $this->input('etudiant_cible'),
            'urgence' => $this->input('urgence') ?? $this->input('degre_urgence'),
            'degre'   => $this->input('degre') ?? $this->input('degre_urgence'),
        ]);
    }

    public function rules(): array
    {
        return [
            'titre'        => 'required|string|max:255',
            'reference'    => 'nullable|string|max:100|unique:publications,reference',
            'category'     => 'required|string|max:100',
            'cible'        => 'required|string|max:100',
            'degre'        => 'required|string|max:100',
            'urgence'      => 'required|string|max:100',
            'texte'        => 'required|string',
            'piece_jointe' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ];
    }
}