<?php

namespace App\Http\Requests\users;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        // get the user id from the route (resource route uses {user})
        $userId = $this->route('user') ? $this->route('user')->id : null;
        return [
            'fname' => 'required',
            'lname' => 'required',
            'email' => ['required','email', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['required','digits:10', Rule::unique('users', 'phone')->ignore($userId)],
            'role_id' => 'required|exists:roles,id|integer',
        ];
    }
}
