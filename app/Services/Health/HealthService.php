<?php

namespace App\Services\Health;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class HealthService
{
    /**
     * @return array{status: string, service: string, laravel_version: string, database: string, records_revision: ?string, server_time: string}
     */
    public function getHealth(): array
    {
        try {
            DB::connection()->getPdo();

            return [
                'status' => 'ok',
                'service' => config('app.name'),
                'laravel_version' => app()->version(),
                'database' => 'connected',
                'records_revision' => $this->getRecordsRevision(),
                'server_time' => now()->toIso8601String(),
            ];
        } catch (Throwable $exception) {
            report($exception);

            return [
                'status' => 'error',
                'service' => config('app.name'),
                'laravel_version' => app()->version(),
                'database' => 'unavailable',
                'records_revision' => null,
                'server_time' => now()->toIso8601String(),
            ];
        }
    }

    private function getRecordsRevision(): string
    {
        if (! Schema::hasTable('tbl_usuario')) {
            return hash('xxh128', 'shared-database-without-admin-tables');
        }

        $snapshot = DB::table('tbl_usuario')
            ->selectRaw('COUNT(*) as total, MAX(usuario_created_at) as last_created_at, MAX(usuario_updated_at) as last_updated_at')
            ->first();

        return hash('xxh128', implode('|', [
            (string) $snapshot->total,
            (string) $snapshot->last_created_at,
            (string) $snapshot->last_updated_at,
        ]));
    }
}
