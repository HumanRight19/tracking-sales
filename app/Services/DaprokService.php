<?php

namespace App\Services;

use App\Models\DaprokMaster;
use App\Models\DaprokDinasSwasta;
use Illuminate\Support\Facades\DB;

class DaprokService
{
    public function createDinasSwasta($dataMaster, $dataDetail)
    {
        return DB::transaction(function () use ($dataMaster, $dataDetail) {

            // 🔒 create master
            $daprok = DaprokMaster::create($dataMaster);

            // 🔴 VALIDASI: tidak boleh ada subtype lain
            if ($daprok->developer || $daprok->dealer) {
                throw new \Exception('Tipe daprok sudah terisi');
            }

            // create detail
            DaprokDinasSwasta::create([
                'id_daprok' => $daprok->id,
                ...$dataDetail
            ]);

            return $daprok;
        });
    }
}
