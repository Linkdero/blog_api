<?php

namespace App\Models\BlogComentario;

use App\Models\BlogLector\BlogLector;
use App\Models\BlogPost\BlogPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogComentario extends Model
{
    public const CREATED_AT = 'comentario_created_at';

    public const UPDATED_AT = 'comentario_updated_at';

    protected $table = 'tbl_blog_comentario';

    protected $primaryKey = 'comentario_id';

    protected $fillable = [
        'post_id',
        'comentario_padre_id',
        'lector_id',
        'comentario_contenido',
        'comentario_estado',
        'comentario_ip_hash',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'post_id', 'post_id');
    }

    public function lector(): BelongsTo
    {
        return $this->belongsTo(BlogLector::class, 'lector_id', 'lector_id');
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(self::class, 'comentario_padre_id', 'comentario_id');
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(self::class, 'comentario_padre_id', 'comentario_id');
    }
}
