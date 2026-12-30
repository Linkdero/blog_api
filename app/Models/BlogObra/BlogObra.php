<?php

namespace App\Models\BlogObra;

use App\Models\BlogMedia\BlogMedia;
use App\Models\BlogPost\BlogPost;
use App\Models\BlogReview\BlogReview;
use App\Models\BlogTopItem\BlogTopItem;
use App\Models\Concerns\HasAutoSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogObra extends Model
{
    use HasAutoSlug;

    public const CREATED_AT = 'obra_created_at';

    public const UPDATED_AT = 'obra_updated_at';

    protected $table = 'tbl_blog_obra';

    protected $primaryKey = 'obra_id';

    protected $slugColumn = 'obra_slug';

    protected $slugSource = 'obra_titulo';

    protected $fillable = [
        'obra_tipo',
        'obra_titulo',
        'obra_sinopsis',
        'obra_fecha_lanzamiento',
        'obra_creador',
        'media_id',
        'obra_datos_extra',
    ];

    protected function casts(): array
    {
        return [
            'obra_fecha_lanzamiento' => 'date',
            'obra_datos_extra' => 'array',
        ];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(BlogMedia::class, 'media_id', 'media_id');
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(BlogPost::class, 'tbl_blog_post_obra', 'obra_id', 'post_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BlogReview::class, 'obra_id', 'obra_id');
    }

    public function topItems(): HasMany
    {
        return $this->hasMany(BlogTopItem::class, 'obra_id', 'obra_id');
    }
}
