<?php

namespace App\Models\BlogCategoria;

use App\Models\BlogPost\BlogPost;
use App\Models\Concerns\HasAutoSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogCategoria extends Model
{
    use HasAutoSlug;

    public const CREATED_AT = 'categoria_created_at';

    public const UPDATED_AT = 'categoria_updated_at';

    protected $table = 'tbl_blog_categoria';

    protected $primaryKey = 'categoria_id';

    protected $slugColumn = 'categoria_slug';

    protected $slugSource = 'categoria_nombre';

    protected $fillable = [
        'categoria_padre_id',
        'categoria_nombre',
        'categoria_descripcion',
        'categoria_color',
        'categoria_icon',
        'categoria_orden',
        'categoria_activo',
    ];

    protected function casts(): array
    {
        return [
            'categoria_orden' => 'integer',
            'categoria_activo' => 'boolean',
        ];
    }

    public function getSlugMaxLength(): int
    {
        return 120;
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(self::class, 'categoria_padre_id', 'categoria_id');
    }

    public function hijas(): HasMany
    {
        return $this->hasMany(self::class, 'categoria_padre_id', 'categoria_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'categoria_id', 'categoria_id');
    }
}
