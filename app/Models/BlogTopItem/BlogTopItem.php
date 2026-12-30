<?php

namespace App\Models\BlogTopItem;

use App\Models\BlogMedia\BlogMedia;
use App\Models\BlogObra\BlogObra;
use App\Models\BlogPost\BlogPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogTopItem extends Model
{
    public $timestamps = false;

    protected $table = 'tbl_blog_top_item';

    protected $primaryKey = 'top_item_id';

    protected $fillable = [
        'post_id',
        'obra_id',
        'media_id',
        'top_item_posicion',
        'top_item_titulo',
        'top_item_descripcion',
        'top_item_video_url',
    ];

    protected function casts(): array
    {
        return [
            'top_item_posicion' => 'integer',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'post_id', 'post_id');
    }

    public function obra(): BelongsTo
    {
        return $this->belongsTo(BlogObra::class, 'obra_id', 'obra_id');
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(BlogMedia::class, 'media_id', 'media_id');
    }
}
