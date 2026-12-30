<?php

namespace App\Models\BlogPostRevision;

use App\Models\BlogPost\BlogPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPostRevision extends Model
{
    public const CREATED_AT = 'revision_created_at';

    public const UPDATED_AT = null;

    protected $table = 'tbl_blog_post_revision';

    protected $primaryKey = 'revision_id';

    protected $fillable = [
        'post_id',
        'usuario_id',
        'revision_titulo',
        'revision_contenido',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'post_id', 'post_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'usuario_id');
    }
}
