<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKorisnikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $korisnikId = $this->route('korisnici')?->id ?? $this->route('korisnik')?->id;

        return [
            'ime'              => ['required', 'string', 'max:100'],
            'prezime'          => ['required', 'string', 'max:100'],
            'jmbg'             => ['required', 'string', 'regex:/^\d{13}$/', Rule::unique('korisnici', 'jmbg')->ignore($korisnikId)],
            'adresa'           => ['nullable', 'string', 'max:255'],
            'opstina'          => ['nullable', 'string', 'max:100'],
            'status_korisnika' => ['required', 'in:aktivan,pasivan'],
            'iznos_naknade'    => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'jmbg.regex'  => 'JMBG mora sadržavati tačno 13 cifara.',
            'jmbg.unique' => 'Korisnik sa ovim JMBG već postoji.',
        ];
    }
}
