<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'surname'  => ['required', 'string', 'max:255'],
            'mail'     => ['required', 'email', 'max:255'],
            'message'  => ['required', 'string', 'max:5000'],
            'privacy'  => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'privacy.accepted' => "Per inviare il messaggio devi dichiarare di aver letto l'informativa privacy.",
        ];
    }
}
