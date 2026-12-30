<?php

namespace App\Models\BlogEtiqueta;

use App\Models\BlogPost\BlogPost;
use App\Models\Concerns\HasAutoSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlogEtiqueta extends Model
{
    use HasAutoSlug;

    public const CREATED_AT = 'etiqueta_created_at';

    public const UPDATED_AT = 'etiqueta_updated_at';

    protected $table = 'tbl_blog_etiqueta';

    protected $primaryKey = 'etiqueta_id';

    protected $slugColumn = 'etiqueta_slug';

    protected $slugSource = 'etiqueta_nombre';

    protected $fillable = ['etiqueta_nombre'];

    public function getSlugMaxLength(): int
    {
        return 120;
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(BlogPost::class, 'tbl_blog_post_etiqueta', 'etiqueta_id', 'post_id');
    }
}
