<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasAutoSlug
{
    public static function bootHasAutoSlug(): void
    {
        static::creating(function ($model): void {
            $model->setSlugAutomatico();
        });

        static::updating(function ($model): void {
            if (blank($model->{$model->getSlugColumn()})) {
                $model->setSlugAutomatico();
            }
        });
    }

    protected function setSlugAutomatico(): void
    {
        $columna = $this->getSlugColumn();
        $maximo = $this->getSlugMaxLength();
        $base = rtrim(Str::limit(Str::slug((string) $this->getSlugSource(), '_'), $maximo, ''), '_');

        if ($base === '') {
            $base = 'registro';
        }

        $slug = $base;
        $contador = 2;

        while ($this->existeSlug($columna, $slug)) {
            $sufijo = '_'.$contador;
            $slug = rtrim(Str::limit($base, max(1, $maximo - strlen($sufijo)), ''), '_').$sufijo;
            $contador++;
        }

        $this->attributes[$columna] = $slug;
    }

    protected function existeSlug(string $columna, string $slug): bool
    {
        return static::query()
            ->where($columna, $slug)
            ->when($this->exists, fn ($query) => $query->where($this->getKeyName(), '!=', $this->getKey()))
            ->exists();
    }

    public function getSlugColumn(): string
    {
        return $this->slugColumn;
    }

    public function getSlugSource(): string
    {
        return (string) $this->{$this->slugSource};
    }

    public function getSlugMaxLength(): int
    {
        return 191;
    }
}
