<?php

namespace App\Http\Requests\BlogPublicacion;

use Illuminate\Foundation\Http\FormRequest;

class GetPublicacionRequest extends FormRequest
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
            'post_id' => ['required', 'integer', 'exists:tbl_blog_post,post_id'],
        ];
    }
}
