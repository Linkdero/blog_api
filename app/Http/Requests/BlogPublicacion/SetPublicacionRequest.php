<?php

namespace App\Http\Requests\BlogPublicacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetPublicacionRequest extends FormRequest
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
                'post_id' => ['required', 'integer', 'exists:tbl_blog_post,post_id'],
            ];
        }

        $isUpdate = $this->isMethod('put');

        return [
            'post_id' => $isUpdate ? ['required', 'integer', 'exists:tbl_blog_post,post_id'] : ['prohibited'],
            'autor_id' => ['required', 'integer', 'exists:tbl_blog_autor,autor_id'],
            'categoria_id' => ['required', 'integer', 'exists:tbl_blog_categoria,categoria_id'],
            'serie_id' => ['nullable', 'integer', 'exists:tbl_blog_serie,serie_id'],
            'post_serie_orden' => ['nullable', 'integer', 'min:0'],
            'media_id' => ['nullable', 'integer', 'exists:tbl_blog_media,media_id'],
            'post_tipo' => ['required', 'string', Rule::in(['articulo', 'review', 'top', 'curiosidad', 'noticia'])],
            'post_titulo' => ['required', 'string', 'max:255'],
            'post_extracto' => ['nullable', 'string', 'max:500'],
            'post_contenido' => ['nullable', 'string'],
            'post_estado' => ['sometimes', 'string', Rule::in(['borrador', 'programado', 'publicado', 'archivado'])],
            'post_publicado_at' => ['nullable', 'date'],
            'post_destacado' => ['nullable', 'boolean'],
            'post_tiene_spoilers' => ['nullable', 'boolean'],
            'post_permite_comentarios' => ['nullable', 'boolean'],
            'post_minutos_lectura' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'post_seo_titulo' => ['nullable', 'string', 'max:70'],
            'post_seo_descripcion' => ['nullable', 'string', 'max:160'],
            'post_canonical_url' => ['nullable', 'string', 'max:500'],
            'post_noindex' => ['nullable', 'boolean'],
            'etiqueta_ids' => ['nullable', 'array'],
            'etiqueta_ids.*' => ['integer', 'exists:tbl_blog_etiqueta,etiqueta_id'],
            'obra_ids' => ['nullable', 'array'],
            'obra_ids.*' => ['integer', 'exists:tbl_blog_obra,obra_id'],
        ];
    }
}
