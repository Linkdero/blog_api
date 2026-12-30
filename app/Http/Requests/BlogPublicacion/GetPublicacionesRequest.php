<?php

namespace App\Http\Requests\BlogPublicacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetPublicacionesRequest extends FormRequest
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
            'post_estado' => ['nullable', 'string', Rule::in(['borrador', 'programado', 'publicado', 'archivado'])],
            'categoria_id' => ['nullable', 'integer', 'exists:tbl_blog_categoria,categoria_id'],
            'autor_id' => ['nullable', 'integer', 'exists:tbl_blog_autor,autor_id'],
            'post_tipo' => ['nullable', 'string', Rule::in(['articulo', 'review', 'top', 'curiosidad', 'noticia'])],
            'buscar' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
