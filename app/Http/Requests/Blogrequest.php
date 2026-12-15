<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'input_author'      => ['required', 'integer', 'exists:users,id'],
            'input_cat'         => ['nullable', 'integer', 'exists:categories,id'],
            'input_title'       => ['required', 'string', 'max:255'],
            'input_description' => ['nullable', 'string', 'max:255'],
            'input_body'        => ['required', 'string'],
            'tags'   => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    /**
     * Custom attribute names for cleaner validation messages.
     */
    public function attributes(): array
    {
        return [
            'input_author' => 'author',
            'category_id'  => 'category',
            'tags.*'       => 'tag',
        ];
    }

    /**
     * Custom error messages (optional).
     */
    public function messages(): array
    {
        return [
            'input_author.required' => 'Please select an author.',
            'input_author.exists'   => 'The selected author is invalid or has been moved to Trash.',
            'body.required'         => 'The blog content cannot be empty.',
        ];
    }
}
