<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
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
            'title'   => ['required', 'string'],
            'content' => ['required', 'string'],
            'image'   => ['nullable', 'image'],
            'comments'   => ['nullable', 'array'],
            'comments.*.body'   => ['nullable', 'string'],
            'comments.*.replies'   => ['nullable', 'array'],
            'comments.*.replies.*.body'   => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*'   => ['nullable', 'exists:tags,id','min:1'],
        ];
    }
}
