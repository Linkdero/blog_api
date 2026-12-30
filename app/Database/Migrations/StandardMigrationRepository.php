<?php

namespace App\Database\Migrations;

use Illuminate\Database\Migrations\DatabaseMigrationRepository;

class StandardMigrationRepository extends DatabaseMigrationRepository
{
    public function getRan()
    {
        return $this->table()
            ->orderBy('migracion_lote')
            ->orderBy('migracion_nombre')
            ->pluck('migracion_nombre')
            ->all();
    }

    public function getMigrations($steps)
    {
        return $this->table()
            ->where('migracion_lote', '>=', 1)
            ->orderByDesc('migracion_lote')
            ->orderByDesc('migracion_nombre')
            ->limit($steps)
            ->get()
            ->map(fn (object $migration): object => $this->toMigrationRecord($migration))
            ->all();
    }

    public function getMigrationsByBatch($batch)
    {
        return $this->table()
            ->where('migracion_lote', $batch)
            ->orderByDesc('migracion_nombre')
            ->get()
            ->map(fn (object $migration): object => $this->toMigrationRecord($migration))
            ->all();
    }

    public function getLast()
    {
        return $this->table()
            ->where('migracion_lote', $this->getLastBatchNumber())
            ->orderByDesc('migracion_nombre')
            ->get()
            ->map(fn (object $migration): object => $this->toMigrationRecord($migration))
            ->all();
    }

    public function getMigrationBatches()
    {
        return $this->table()
            ->orderBy('migracion_lote')
            ->orderBy('migracion_nombre')
            ->pluck('migracion_lote', 'migracion_nombre')
            ->all();
    }

    public function log($file, $batch)
    {
        $this->table()->insert([
            'migracion_nombre' => $file,
            'migracion_lote' => $batch,
        ]);
    }

    public function delete($migration)
    {
        $this->table()
            ->where('migracion_nombre', $migration->migration)
            ->delete();
    }

    public function getLastBatchNumber()
    {
        return $this->table()->max('migracion_lote');
    }

    public function createRepository()
    {
        $this->getConnection()->getSchemaBuilder()->create($this->table, function ($table): void {
            $table->increments('migracion_id');
            $table->string('migracion_nombre');
            $table->integer('migracion_lote');
        });
    }

    /**
     * @return object{id: int, migration: string, batch: int}
     */
    private function toMigrationRecord(object $migration): object
    {
        return (object) [
            'id' => $migration->migracion_id,
            'migration' => $migration->migracion_nombre,
            'batch' => $migration->migracion_lote,
        ];
    }
}
