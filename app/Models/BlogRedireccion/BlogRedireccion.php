<?php

namespace App\Models\BlogRedireccion;

use Illuminate\Database\Eloquent\Model;

class BlogRedireccion extends Model
{
    public const CREATED_AT = 'redireccion_created_at';

    public const UPDATED_AT = 'redireccion_updated_at';

    protected $table = 'tbl_blog_redireccion';

    protected $primaryKey = 'redireccion_id';

    protected $fillable = [
        'redireccion_origen',
        'redireccion_destino',
        'redireccion_codigo',
    ];

    protected function casts(): array
    {
        return [
            'redireccion_codigo' => 'integer',
        ];
    }
}
