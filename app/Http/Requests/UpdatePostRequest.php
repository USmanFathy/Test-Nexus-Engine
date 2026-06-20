<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],

            'image' => ['nullable', 'image'],

            'comments' => ['sometimes', 'array'],
            'comments.*.id' => ['sometimes', 'integer'],
            'comments.*.body' => ['required_with:comments', 'string'],

            'comments.*.replies' => ['sometimes', 'array'],
            'comments.*.replies.*.id' => ['sometimes', 'integer'],
            'comments.*.replies.*.body' => ['required_with:comments.*.replies', 'string'],

            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer'],
        ];
    }
}
