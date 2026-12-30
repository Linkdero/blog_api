<?php

namespace App\Models\Concerns;

use App\Services\Auditoria\AuditoriaService;
use Illuminate\Support\Arr;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model): void {
            $model->setEventoAuditoria('CREAR', null, $model->getAttributes());
        });

        static::updated(function ($model): void {
            $cambios = $model->getChanges();
            $datosAntes = Arr::only($model->getOriginal(), array_keys($cambios));

            $model->setEventoAuditoria('ACTUALIZAR', $datosAntes, $model->getAttributes());
        });

        static::deleted(function ($model): void {
            $model->setEventoAuditoria('ELIMINAR', $model->getOriginal(), null);
        });
    }

    /**
     * @param  array<string, mixed>|null  $datosAntes
     * @param  array<string, mixed>|null  $datosDespues
     */
    protected function setEventoAuditoria(string $crud, ?array $datosAntes, ?array $datosDespues): void
    {
        $subModuloId = method_exists($this, 'getAuditoriaSubModuloId')
            ? $this->getAuditoriaSubModuloId()
            : null;

        app(AuditoriaService::class)->setEventoPendiente([
            'auditoria_entidad' => $this->getTable(),
            'auditoria_entidad_id' => $this->getKey(),
            'sub_modulo_id' => $subModuloId,
            'auditoria_crud' => $crud,
            'auditoria_descripcion' => $this->getAuditoriaDescripcion($crud),
            'auditoria_datos_antes' => $datosAntes,
            'auditoria_datos_despues' => $datosDespues,
        ]);
    }

    protected function getAuditoriaDescripcion(string $crud): string
    {
        $verbo = match ($crud) {
            'CREAR' => 'Creó',
            'ACTUALIZAR' => 'Actualizó',
            'ELIMINAR' => 'Eliminó',
            default => $crud,
        };

        $etiqueta = method_exists($this, 'getAuditoriaEtiqueta')
            ? $this->getAuditoriaEtiqueta()
            : "el registro {$this->getKey()} de {$this->getTable()}";

        return "{$verbo} {$etiqueta}";
    }
}
