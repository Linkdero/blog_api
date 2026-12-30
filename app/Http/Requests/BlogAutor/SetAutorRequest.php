<?php

namespace App\Http\Requests\BlogAutor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetAutorRequest extends FormRequest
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
        if ($this->isMethod('delete')) {
            return [
                'autor_id' => ['required', 'integer', 'exists:tbl_blog_autor,autor_id'],
            ];
        }

        $isUpdate = $this->isMethod('put');
        $uniqueUsuario = Rule::unique('tbl_blog_autor', 'usuario_id');

        if ($isUpdate) {
            $uniqueUsuario->ignore($this->integer('autor_id'), 'autor_id');
        }

        return [
            'autor_id' => $isUpdate ? ['required', 'integer', 'exists:tbl_blog_autor,autor_id'] : ['prohibited'],
            'usuario_id' => ['required', 'integer', 'exists:tbl_usuario,usuario_id', $uniqueUsuario],
            'media_id' => ['nullable', 'integer', 'exists:tbl_blog_media,media_id'],
            'autor_nombre' => ['required', 'string', 'max:191'],
            'autor_biografia' => ['nullable', 'string'],
            'autor_redes' => ['nullable', 'array'],
            'autor_activo' => ['nullable', 'boolean'],
        ];
    }
}
