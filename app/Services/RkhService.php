<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Rkh;

class RkhService
{
    /*
    =========================================
    CREATE INITIAL RKH (DARI DAPROK)
    =========================================
    */
    public function createInitial(array $data)
    {
        return DB::transaction(function () use ($data) {

            // 🔒 LOCK BY DAPROK
            $existing = Rkh::where('id_daprok', $data['id_daprok'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                throw new \Exception('Masih ada chain aktif pada daprok ini');
            }

            // =========================================
            // LIMIT HARIAN
            // =========================================
            $tanggal = Carbon::parse($data['tanggal_rencana_pelaksanaan']);
            $limit = $tanggal->isFriday() ? 2 : 10;

            $count = Rkh::whereDate('tanggal_rencana_pelaksanaan', $tanggal)->count();

            if ($count >= $limit) {
                throw new \Exception("Limit RKH harian tercapai (max $limit)");
            }

            // =========================================
            // CREATE
            // =========================================
            return Rkh::create([
                ...$data,
                'level_follow_up' => 0,
                'source_kategori' => 'initial',
                'status_proses' => 'terjadwal',
                'status_outcome' => 'normal',
                'is_active' => true,
            ]);
        });
    }

    /*
    =========================================
    FOLLOW UP
    =========================================
    */
    public function handleFollowUp(array $data)
    {
        return DB::transaction(function () use ($data) {

            $rkh = Rkh::lockForUpdate()->findOrFail($data['id_rkh']);

            // ❌ sudah closing / list merah
            if (in_array($rkh->status_outcome, ['closing', 'list_merah'])) {
                throw new \Exception('Tidak bisa follow up');
            }

            // =========================================
            // MAX FOLLOW UP
            // =========================================
            if ($rkh->level_follow_up >= 2) {

                $rkh->update([
                    'status_proses' => 'selesai',
                    'status_outcome' => 'list_merah',
                    'is_active' => false
                ]);

                return $rkh;
            }

            // =========================================
            // UPDATE RKH LAMA
            // =========================================
            $rkh->update([
                'status_proses' => 'selesai',
                'status_outcome' => 'normal',
                'is_active' => false
            ]);

            // =========================================
            // CREATE RKH BARU (FOLLOW UP)
            // =========================================
            return Rkh::create([
                'id_user' => $rkh->id_user,
                'id_daprok' => $rkh->id_daprok,
                'id_parent_rkh' => $rkh->id,

                'tanggal_rencana_pelaksanaan' => $data['tanggal_follow_up'],
                'id_ref_tujuan_visit' => $data['id_ref_tujuan_followup'],

                'level_follow_up' => $rkh->level_follow_up + 1,
                'source_kategori' => $data['source_kategori'],

                'status_proses' => 'terjadwal',
                'status_outcome' => 'normal',
                'is_active' => true,
            ]);
        });
    }

    /*
    =========================================
    CLOSING
    =========================================
    */
    public function handleClosing(string $id_rkh)
    {
        return DB::transaction(function () use ($id_rkh) {

            $rkh = Rkh::lockForUpdate()->findOrFail($id_rkh);

            return $rkh->update([
                'status_proses' => 'selesai',
                'status_outcome' => 'closing',
                'is_active' => false
            ]);
        });
    }

    /*
    =========================================
    REJECT / LIST MERAH
    =========================================
    */
    public function handleReject(string $id_rkh)
    {
        return DB::transaction(function () use ($id_rkh) {

            $rkh = Rkh::lockForUpdate()->findOrFail($id_rkh);

            return $rkh->update([
                'status_proses' => 'selesai',
                'status_outcome' => 'list_merah',
                'is_active' => false
            ]);
        });
    }
}