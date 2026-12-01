<?php

namespace App\Services;

use App\Models\Material;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockService
{
    /**
     * Catat mutasi stok sekaligus update saldo di tabel materials.
     */
    public function record(
        int $materialId,
        string $type,
        int $qty,
        ?string $note = null,
        ?int $orderId = null,
        ?int $userId = null
    ): StockMovement {
        if (!in_array($type, ['masuk', 'keluar', 'dibuang'])) {
            throw new InvalidArgumentException('Tipe mutasi tidak valid.');
        }

        if ($qty <= 0) {
            throw new InvalidArgumentException('Qty harus lebih dari 0.');
        }

        return DB::transaction(function () use ($materialId, $type, $qty, $note, $orderId, $userId) {
            // lockForUpdate: kunci baris supaya tidak ditabrak proses lain
            $material = Material::lockForUpdate()->findOrFail($materialId);

            if ($type === 'masuk') {
                $material->stock += $qty;
            } else {
                // 'keluar' dan 'dibuang' sama-sama mengurangi stok
                if ($material->stock < $qty) {
                    throw new InvalidArgumentException(
                        "Stok {$material->name} tidak cukup (sisa {$material->stock}, diminta {$qty})."
                    );
                }
                $material->stock -= $qty;
            }

            $material->save();

            return StockMovement::create([
                'material_id' => $material->id,
                'type'        => $type,
                'qty'         => $qty,
                'note'        => $note,
                'order_id'    => $orderId,
                'user_id'     => $userId,
            ]);
        });
    }
}