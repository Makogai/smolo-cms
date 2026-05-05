<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIsplataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'korisnik_id'   => ['required', 'exists:korisnici,id'],
            'predmet_id'    => ['nullable', 'exists:predmeti,id'],
            'datum_isplate' => ['required', 'date'],
            'iznos'         => ['required', 'numeric', 'min:0.01'],
            'tip_isplate'   => ['required', 'in:redovna,razlika,dodatna'],
            'broj_spiska'   => ['nullable', 'string', 'max:255'],
            'nacin_isplate' => ['required', 'in:posta,banka'],
        ];
    }
}
