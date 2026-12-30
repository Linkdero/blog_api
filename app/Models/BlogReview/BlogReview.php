<?php

namespace App\Models\BlogReview;

use App\Models\BlogObra\BlogObra;
use App\Models\BlogPost\BlogPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogReview extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $table = 'tbl_blog_review';

    protected $primaryKey = 'post_id';

    protected $keyType = 'int';

    protected $fillable = [
        'post_id',
        'obra_id',
        'review_puntuacion',
        'review_pros',
        'review_contras',
        'review_veredicto',
        'review_plataforma',
    ];

    protected function casts(): array
    {
        return [
            'review_puntuacion' => 'decimal:1',
            'review_pros' => 'array',
            'review_contras' => 'array',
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
}
