<?php

namespace App\Models\BlogPost;

use App\Models\BlogAutor\BlogAutor;
use App\Models\BlogCategoria\BlogCategoria;
use App\Models\BlogComentario\BlogComentario;
use App\Models\BlogEtiqueta\BlogEtiqueta;
use App\Models\BlogMedia\BlogMedia;
use App\Models\BlogObra\BlogObra;
use App\Models\BlogPostRevision\BlogPostRevision;
use App\Models\BlogPostVista\BlogPostVista;
use App\Models\BlogReview\BlogReview;
use App\Models\BlogSerie\BlogSerie;
use App\Models\BlogTopItem\BlogTopItem;
use App\Models\Concerns\HasAutoSlug;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use HasAutoSlug, SoftDeletes;

    public const CREATED_AT = 'post_created_at';

    public const UPDATED_AT = 'post_updated_at';

    public const DELETED_AT = 'post_deleted_at';

    protected $table = 'tbl_blog_post';

    protected $primaryKey = 'post_id';

    protected $slugColumn = 'post_slug';

    protected $slugSource = 'post_titulo';

    protected $fillable = [
        'usuario_id',
        'autor_id',
        'categoria_id',
        'serie_id',
        'post_serie_orden',
        'media_id',
        'post_tipo',
        'post_titulo',
        'post_extracto',
        'post_contenido',
        'post_estado',
        'post_publicado_at',
        'post_destacado',
        'post_tiene_spoilers',
        'post_permite_comentarios',
        'post_minutos_lectura',
        'post_seo_titulo',
        'post_seo_descripcion',
        'post_canonical_url',
        'post_noindex',
    ];

    protected function casts(): array
    {
        return [
            'post_serie_orden' => 'integer',
            'post_publicado_at' => 'datetime',
            'post_destacado' => 'boolean',
            'post_tiene_spoilers' => 'boolean',
            'post_permite_comentarios' => 'boolean',
            'post_minutos_lectura' => 'integer',
            'post_noindex' => 'boolean',
            'post_deleted_at' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(BlogAutor::class, 'autor_id', 'autor_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(BlogCategoria::class, 'categoria_id', 'categoria_id');
    }

    public function serie(): BelongsTo
    {
        return $this->belongsTo(BlogSerie::class, 'serie_id', 'serie_id');
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(BlogMedia::class, 'media_id', 'media_id');
    }

    public function etiquetas(): BelongsToMany
    {
        return $this->belongsToMany(BlogEtiqueta::class, 'tbl_blog_post_etiqueta', 'post_id', 'etiqueta_id');
    }

    public function obras(): BelongsToMany
    {
        return $this->belongsToMany(BlogObra::class, 'tbl_blog_post_obra', 'post_id', 'obra_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(BlogReview::class, 'post_id', 'post_id');
    }

    public function topItems(): HasMany
    {
        return $this->hasMany(BlogTopItem::class, 'post_id', 'post_id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(BlogComentario::class, 'post_id', 'post_id');
    }

    public function revisiones(): HasMany
    {
        return $this->hasMany(BlogPostRevision::class, 'post_id', 'post_id');
    }

    public function vistas(): HasMany
    {
        return $this->hasMany(BlogPostVista::class, 'post_id', 'post_id');
    }
}
