<?php

namespace App\Http\Requests\users;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'fname' => ['required','string','min:2'],
            'lname' => ['required','string','min:2'],
            'email' => ['required','string','email', 'unique:users,email'],
            'phone' => ['required','numeric','digits:10','unique:users,phone'],
            'role_id' => 'required|exists:roles,id|integer',
        ];
    }
}
