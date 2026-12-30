<?php

namespace App\Models\BlogLector;

use App\Models\BlogComentario\BlogComentario;
use App\Models\BlogMedia\BlogMedia;
use App\Models\Concerns\HasAutoSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogLector extends Model
{
    use HasAutoSlug;

    public const CREATED_AT = 'lector_created_at';

    public const UPDATED_AT = 'lector_updated_at';

    protected $table = 'tbl_blog_lector';

    protected $primaryKey = 'lector_id';

    protected $slugColumn = 'lector_slug';

    protected $slugSource = 'lector_nombre';

    protected $fillable = [
        'media_id',
        'lector_nombre',
        'lector_email',
        'lector_password',
        'lector_biografia',
        'lector_activo',
        'lector_email_verificado_en',
    ];

    protected $hidden = ['lector_password'];

    protected function casts(): array
    {
        return [
            'lector_password' => 'hashed',
            'lector_activo' => 'boolean',
            'lector_email_verificado_en' => 'datetime',
        ];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(BlogMedia::class, 'media_id', 'media_id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(BlogComentario::class, 'lector_id', 'lector_id');
    }
}
