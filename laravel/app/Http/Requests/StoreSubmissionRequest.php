<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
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
            'email' => ['required','email','unique:submissions,email'],
            'description' => ['required','string','min:10'],
            'description_hash' => ['required','size:64','unique:submissions,description_hash'],
        ];
    }

    public function prepareForValidation(): void
    {
        $desc = (string) $this->input('description', '');
        $this->merge(['description_hash' => hash('sha256', $desc)]);
    }
}
