<?php

namespace App\Models\BlogSuscriptor;

use Illuminate\Database\Eloquent\Model;

class BlogSuscriptor extends Model
{
    public const CREATED_AT = 'suscriptor_created_at';

    public const UPDATED_AT = 'suscriptor_updated_at';

    protected $table = 'tbl_blog_suscriptor';

    protected $primaryKey = 'suscriptor_id';

    protected $fillable = [
        'suscriptor_email',
        'suscriptor_nombre',
        'suscriptor_token',
        'suscriptor_confirmado_at',
        'suscriptor_baja_at',
    ];

    protected function casts(): array
    {
        return [
            'suscriptor_confirmado_at' => 'datetime',
            'suscriptor_baja_at' => 'datetime',
        ];
    }
}
