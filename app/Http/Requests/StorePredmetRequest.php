<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePredmetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'korisnik_id'        => ['required', 'exists:korisnici,id'],
            'status_predmeta_id' => ['required', 'exists:status_predmeta,id'],
            'datum_podnosenja'   => ['required', 'date'],
            'napomena'           => ['nullable', 'string'],
        ];
    }
}
