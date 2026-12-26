<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEtudiantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'gender'     => 'required|in:homme,femme',
            'promotion'  => 'required|string|max:100',
            'email'      => 'required|email|unique:etudiants,email',
            'password'   => 'required|string|min:8|confirmed',
        ];
    }
}