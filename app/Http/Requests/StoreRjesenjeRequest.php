<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRjesenjeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'predmet_id'      => ['required', 'exists:predmeti,id'],
            'broj_rjesenja'   => ['required', 'string', 'max:255', Rule::unique('rjesenja', 'broj_rjesenja')],
            'tip'             => ['required', 'in:odobreno,odbijeno'],
            'datum_donosenja' => ['required', 'date'],
            'datum_vazenja'   => ['nullable', 'date', 'after_or_equal:datum_donosenja'],
            'obrazlozenje'    => ['required', 'string', 'min:5'],
        ];
    }
}
