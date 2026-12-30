<?php

namespace App\Models\BlogMedia;

use App\Models\BlogAutor\BlogAutor;
use App\Models\BlogLector\BlogLector;
use App\Models\BlogObra\BlogObra;
use App\Models\BlogPost\BlogPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogMedia extends Model
{
    public const CREATED_AT = 'media_created_at';

    public const UPDATED_AT = 'media_updated_at';

    protected $table = 'tbl_blog_media';

    protected $primaryKey = 'media_id';

    protected $fillable = [
        'media_ruta',
        'media_nombre',
        'media_mime',
        'media_peso_bytes',
        'media_ancho',
        'media_alto',
        'media_alt',
        'media_creditos',
    ];

    protected function casts(): array
    {
        return [
            'media_peso_bytes' => 'integer',
            'media_ancho' => 'integer',
            'media_alto' => 'integer',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'media_id', 'media_id');
    }

    public function obras(): HasMany
    {
        return $this->hasMany(BlogObra::class, 'media_id', 'media_id');
    }

    public function autores(): HasMany
    {
        return $this->hasMany(BlogAutor::class, 'media_id', 'media_id');
    }

    public function lectores(): HasMany
    {
        return $this->hasMany(BlogLector::class, 'media_id', 'media_id');
    }
}
