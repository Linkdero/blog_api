<?php

namespace App\Http\Requests\BlogAutor;

use Illuminate\Foundation\Http\FormRequest;

class GetAutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'autor_id' => ['required', 'integer', 'exists:tbl_blog_autor,autor_id'],
        ];
    }
}
