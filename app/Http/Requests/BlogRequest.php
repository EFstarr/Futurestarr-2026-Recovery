<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
{
    public function authorize()
    {
        // All users are allowed; adjust if needed
        return true;
    }

    public function rules()
    {
        return [
            'blog_id' => 'required|numeric|min:1',
            'message' => 'required|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'blog_id.required' => 'The blog ID is required.',
            'blog_id.numeric' => 'The blog ID must be a number.',
            'message.required' => 'Please enter a comment message.',
        ];
    }
}
