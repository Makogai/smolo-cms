<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOdlukaNaknadeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'broj_odluke'  => ['required', 'string', 'max:255', Rule::unique('odluke_naknade', 'broj_odluke')],
            'datum_odluke' => ['required', 'date'],
            'iznos'        => ['required', 'numeric', 'min:0.01'],
            'vazi_od'      => ['required', 'date'],
            'opis'         => ['nullable', 'string'],
        ];
    }
}
