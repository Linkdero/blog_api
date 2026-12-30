<?php

namespace App\Models\Rol;

use App\Models\User;
use Database\Factories\Rol\RolFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    use HasFactory;

    public const CREATED_AT = 'rol_created_at';

    public const UPDATED_AT = 'rol_updated_at';

    protected $table = 'tbl_rol';

    protected $primaryKey = 'rol_id';

    protected $fillable = [
        'rol_nombre',
        'rol_descripcion',
    ];

    protected static function newFactory(): RolFactory
    {
        return RolFactory::new();
    }

    /**
     * @return HasMany<User, $this>
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'rol_id', 'rol_id');
    }
}
