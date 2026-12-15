<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       return [
            'name'   => ['required', 'string', 'max:255'],
            'email'  => [
                'required',
                'email',
                // Ignore ID on update, checks all rows on create
                Rule::unique('users', 'email')->ignore($this->route('id')),
            ],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Name cannot be empty.',
            'name.max'   => 'Name cannot be more that 255 characters.',
            'email.required'  => 'Email cannot be empty.',
            'email.email'     => 'Please enter a valid email.',
            'email.unique'    => 'Email is already used.',
        ];
    }
}
