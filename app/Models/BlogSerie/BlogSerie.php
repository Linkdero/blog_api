<?php

namespace App\Models\BlogSerie;

use App\Models\BlogPost\BlogPost;
use App\Models\Concerns\HasAutoSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogSerie extends Model
{
    use HasAutoSlug;

    public const CREATED_AT = 'serie_created_at';

    public const UPDATED_AT = 'serie_updated_at';

    protected $table = 'tbl_blog_serie';

    protected $primaryKey = 'serie_id';

    protected $slugColumn = 'serie_slug';

    protected $slugSource = 'serie_nombre';

    protected $fillable = ['serie_nombre', 'serie_descripcion'];

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'serie_id', 'serie_id');
    }
}
