<?php

namespace App\Models;

use App\Models\PersonalAccessToken\PersonalAccessToken;
use App\Models\Rol\Rol;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['rol_id', 'usuario_nombre', 'usuario_email', 'usuario_password'])]
#[Hidden(['usuario_password', 'usuario_remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const CREATED_AT = 'usuario_created_at';

    public const UPDATED_AT = 'usuario_updated_at';

    protected $table = 'tbl_usuario';

    protected $primaryKey = 'usuario_id';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'usuario_email_verified_at' => 'datetime',
            'usuario_password' => 'hashed',
        ];
    }

    public function getAuthPasswordName()
    {
        return 'usuario_password';
    }

    public function getAuthPassword()
    {
        return $this->usuario_password;
    }

    public function getRememberTokenName()
    {
        return 'usuario_remember_token';
    }

    public function getRememberToken()
    {
        return $this->usuario_remember_token;
    }

    public function setRememberToken($value)
    {
        $this->usuario_remember_token = $value;
    }

    /**
     * @return BelongsTo<Rol, $this>
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'rol_id');
    }

    /**
     * @return MorphMany<PersonalAccessToken, $this>
     */
    public function tokens(): MorphMany
    {
        return $this->morphMany(
            PersonalAccessToken::class,
            'personal_access_token',
            'personal_access_token_type',
            'personal_access_token_type_id',
        );
    }
}
