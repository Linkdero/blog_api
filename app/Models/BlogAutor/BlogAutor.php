<?php

namespace App\Models\BlogAutor;

use App\Models\BlogMedia\BlogMedia;
use App\Models\BlogPost\BlogPost;
use App\Models\Concerns\HasAutoSlug;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogAutor extends Model
{
    use HasAutoSlug;

    public const CREATED_AT = 'autor_created_at';

    public const UPDATED_AT = 'autor_updated_at';

    protected $table = 'tbl_blog_autor';

    protected $primaryKey = 'autor_id';

    protected $slugColumn = 'autor_slug';

    protected $slugSource = 'autor_nombre';

    protected $fillable = [
        'usuario_id',
        'media_id',
        'autor_nombre',
        'autor_biografia',
        'autor_redes',
        'autor_activo',
    ];

    protected function casts(): array
    {
        return [
            'autor_redes' => 'array',
            'autor_activo' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(BlogMedia::class, 'media_id', 'media_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'autor_id', 'autor_id');
    }
}
