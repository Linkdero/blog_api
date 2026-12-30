<?php

namespace App\Models\BlogPostVista;

use App\Models\BlogPost\BlogPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPostVista extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $table = 'tbl_blog_post_vista';

    protected $primaryKey = null;

    protected $fillable = [
        'post_id',
        'vista_fecha',
        'vista_total',
    ];

    protected function casts(): array
    {
        return [
            'vista_fecha' => 'date',
            'vista_total' => 'integer',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'post_id', 'post_id');
    }
}
