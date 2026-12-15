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
            'input_cat'         => ['required', 'integer', 'exists:categories,id'],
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
            'input_author'      => 'author',
            'input_cat'         => 'category',
            'input_title'       => 'title',
            'input_description' => 'description',
            'input_body'        => 'blog content',
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            // Author
            'input_author.required'    => 'Please select an author.',
            'input_author.integer'     => 'The selected author is invalid.',
            'input_author.exists'      => 'The selected author is invalid or has been moved to Trash.',

            // Category
            'input_cat.required'       => 'Please select a category.',
            'input_cat.integer'        => 'The selected category is invalid.',
            'input_cat.exists'         => 'The selected category does not exist.',

            // Title
            'input_title.required'     => 'Please enter a blog title.',
            'input_title.string'       => 'The blog title must be valid text.',
            'input_title.max'          => 'The blog title cannot exceed 255 characters.',

            // Description
            'input_description.string' => 'The description must be valid text.',
            'input_description.max'    => 'The description cannot exceed 255 characters.',

            // Body
            'input_body.required'      => 'The blog content cannot be empty.',
            'input_body.string'        => 'The blog content must be valid text.',
        ];
    }
}