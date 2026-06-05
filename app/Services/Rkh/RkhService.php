<?php

namespace App\Services\Rkh;

use Exception;
use App\Models\Rkh;
use App\Models\RefStatusProses;
use App\Models\RefStatusOutcome;
use App\Models\RefSourceKategori;
use App\Models\RefApprovalStatus;
use Illuminate\Support\Facades\Auth;

use App\Support\ApprovalStatus;
use App\Support\SourceKategori;
use App\Support\StatusOutcome;
use App\Support\StatusProses;

class RkhService
{
    /*
    |--------------------------------------------------------------------------
    | CREATE INITIAL RKH
    |--------------------------------------------------------------------------
    */

    public function create(array $data): Rkh
    {
        return Rkh::create([

            'id_user' => Auth::id(),

            'id_daprok' => $data['id_daprok'],

            'id_ref_tujuan_visit' => $data['id_ref_tujuan_visit'],

            'tanggal_rencana_pelaksanaan'
            => $data['tanggal_rencana_pelaksanaan'],

            'target_kunjungan'
            => $data['target_kunjungan'] ?? null,

            'target_output'
            => $data['target_output'] ?? null,

            'estimasi_prospek'
            => $data['estimasi_prospek'] ?? null,

            'tipe_nilai_estimasi_prospek'
            => $data['tipe_nilai_estimasi_prospek'] ?? null,

            /*
            |--------------------------------------------------------------------------
            | LIFECYCLE
            |--------------------------------------------------------------------------
            */

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::TERJADWAL
                ),

            'id_ref_status_outcome'
            => $this->getStatusOutcomeId(
                    StatusOutcome::NORMAL
                ),

            'id_ref_source_kategori'
            => $this->getSourceKategoriId(
                    SourceKategori::INITIAL
                ),

            'id_ref_approval_status'
            => $this->getApprovalStatusId(
                    ApprovalStatus::PENDING
                ),

            'level_follow_up' => 0,

            'is_active' => true,

            'is_locked' => false,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FOLLOW UP
    |--------------------------------------------------------------------------
    */

    public function handleFollowUp(array $payload): Rkh
    {
        $parent = Rkh::lockForUpdate()
            ->findOrFail($payload['id_rkh']);

        if ($parent->hasReachedMaxFollowUp()) {

            throw new Exception(
                'Follow up sudah mencapai batas maksimal'
            );
        }

        $statusPending = $this->getApprovalStatusId(
            ApprovalStatus::PENDING
        );

        if (
            $parent->id_ref_approval_status === $statusPending
        ) {
            throw new Exception(
                'RKH belum disetujui supervisor'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PARENT SELESAI
        |--------------------------------------------------------------------------
        */

        $parent->update([

            'is_active' => false,

            'last_follow_up_at' => now(),

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::SELESAI
                ),
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE CHILD
        |--------------------------------------------------------------------------
        */

        return Rkh::create([

            'id_user'
            => $parent->id_user,

            'id_daprok'
            => $parent->id_daprok,

            'id_parent_rkh'
            => $parent->id,

            'id_ref_tujuan_visit'
            => $payload['id_ref_tujuan_visit'],

            'tanggal_rencana_pelaksanaan'
            => $payload['tanggal_follow_up'],

            'target_kunjungan'
            => $parent->target_kunjungan,

            'target_output'
            => $parent->target_output,

            'estimasi_prospek'
            => $parent->estimasi_prospek,

            'tipe_nilai_estimasi_prospek'
            => $parent->tipe_nilai_estimasi_prospek,

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::TERJADWAL
                ),

            'id_ref_status_outcome'
            => $this->getStatusOutcomeId(
                    StatusOutcome::NORMAL
                ),

            'id_ref_source_kategori'
            => $this->getSourceKategoriId(
                    $payload['source_kategori']
                ),

            /*
            |--------------------------------------------------------------------------
            | APPROVAL
            |--------------------------------------------------------------------------
            */

            'id_ref_approval_status'
            => $this->getApprovalStatusId(
                    ApprovalStatus::PENDING
                ),

            'approved_by'
            => null,

            'approved_at'
            => null,

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP LEVEL
            |--------------------------------------------------------------------------
            */

            'level_follow_up'
            => $parent->level_follow_up + 1,

            'is_active' => true,

            'is_locked' => false,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSING
    |--------------------------------------------------------------------------
    */

    public function handleClosing(string $rkhId): void
    {
        $rkh = Rkh::lockForUpdate()
            ->findOrFail($rkhId);

        $rkh->update([

            'id_ref_status_outcome'
            => $this->getStatusOutcomeId(
                    StatusOutcome::CLOSING
                ),

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::SELESAI
                ),

            'closed_at'
            => now(),

            'closed_by'
            => Auth::id(),

            'is_active'
            => false,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT / LIST MERAH
    |--------------------------------------------------------------------------
    */

    public function handleReject(
        string $rkhId
    ): void {

        $rkh = Rkh::lockForUpdate()
            ->findOrFail($rkhId);

        $rkh->update([

            'id_ref_status_outcome'
            => $this->getStatusOutcomeId(
                    StatusOutcome::LIST_MERAH
                ),

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::SELESAI
                ),

            'closed_at'
            => now(),

            'closed_by'
            => Auth::id(),

            'is_active'
            => false,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS
    |--------------------------------------------------------------------------
    */

    public function markAsProcess(Rkh $rkh): void
    {
        $rkh->update([

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::PROSES
                ),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FINISHED
    |--------------------------------------------------------------------------
    */

    public function markAsFinished(Rkh $rkh): void
    {
        $rkh->update([

            'id_ref_status_proses'
            => $this->getStatusProsesId(
                    StatusProses::SELESAI
                ),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS LOOKUP
    |--------------------------------------------------------------------------
    */

    private function getStatusProsesId(
        string $kode
    ): string {

        return RefStatusProses::query()

            ->where(
                'kode_status',
                $kode
            )

            ->value('id');
    }

    private function getStatusOutcomeId(
        string $kode
    ): string {

        return RefStatusOutcome::query()

            ->where(
                'kode_outcome',
                $kode
            )

            ->value('id');
    }

    private function getSourceKategoriId(
        string $kode
    ): string {

        return RefSourceKategori::query()

            ->where(
                'kode_source',
                $kode
            )

            ->value('id');
    }

    private function getApprovalStatusId(
        string $kode
    ): string {

        return RefApprovalStatus::query()

            ->where(
                'kode_status',
                $kode
            )

            ->value('id');
    }

    public function markAsCompleted(
        Rkh $rkh
    ): void {

        $statusSelesai = RefStatusProses::query()
            ->where('kode_status', 'SELESAI')
            ->firstOrFail();

        $rkh->update([

            'id_ref_status_proses' => $statusSelesai->id,

            'is_locked' => true,
        ]);
    }
}