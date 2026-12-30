<?php

namespace App\Models\PersonalAccessToken;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    public const CREATED_AT = 'personal_access_token_created_at';

    public const UPDATED_AT = 'personal_access_token_updated_at';

    protected $table = 'tbl_personal_access_token';

    protected $primaryKey = 'personal_access_token_id';

    protected $fillable = [
        'name',
        'token',
        'abilities',
        'expires_at',
    ];

    protected $hidden = [
        'personal_access_token_token',
    ];

    public function tokenable()
    {
        return $this->morphTo(
            'personal_access_token',
            'personal_access_token_type',
            'personal_access_token_type_id',
        );
    }

    public static function findToken($token)
    {
        if (! str_contains($token, '|')) {
            return static::where('personal_access_token_token', hash('sha256', $token))->first();
        }

        [$id, $plainTextToken] = explode('|', $token, 2);

        if ($instance = static::find($id)) {
            return hash_equals($instance->personal_access_token_token, hash('sha256', $plainTextToken))
                ? $instance
                : null;
        }

        return null;
    }

    public function can($ability)
    {
        return in_array('*', $this->abilities, true) || in_array($ability, $this->abilities, true);
    }

    public function cant($ability)
    {
        return ! $this->can($ability);
    }

    public function getNameAttribute()
    {
        return $this->attributes['personal_access_token_name'] ?? null;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['personal_access_token_name'] = $value;
    }

    public function getTokenAttribute()
    {
        return $this->attributes['personal_access_token_token'] ?? null;
    }

    public function setTokenAttribute($value): void
    {
        $this->attributes['personal_access_token_token'] = $value;
    }

    public function getAbilitiesAttribute()
    {
        $abilities = $this->attributes['personal_access_token_abilities'] ?? null;

        return $abilities ? json_decode($abilities, true) : [];
    }

    public function setAbilitiesAttribute($value): void
    {
        $this->attributes['personal_access_token_abilities'] = json_encode($value);
    }

    public function getLastUsedAtAttribute()
    {
        $value = $this->attributes['personal_access_token_last_used_at'] ?? null;

        return $value === null ? null : $this->asDateTime($value);
    }

    public function setLastUsedAtAttribute($value): void
    {
        $this->attributes['personal_access_token_last_used_at'] = $value === null ? null : $this->fromDateTime($value);
    }

    public function getExpiresAtAttribute()
    {
        $value = $this->attributes['personal_access_token_expires_at'] ?? null;

        return $value === null ? null : $this->asDateTime($value);
    }

    public function setExpiresAtAttribute($value): void
    {
        $this->attributes['personal_access_token_expires_at'] = $value === null ? null : $this->fromDateTime($value);
    }

    public function getCreatedAtAttribute()
    {
        $value = $this->attributes['personal_access_token_created_at'] ?? null;

        return $value === null ? null : $this->asDateTime($value);
    }

    public function getUpdatedAtAttribute()
    {
        $value = $this->attributes['personal_access_token_updated_at'] ?? null;

        return $value === null ? null : $this->asDateTime($value);
    }
}
