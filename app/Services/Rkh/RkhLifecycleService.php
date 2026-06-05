<?php

namespace App\Services\Rkh;

use App\Models\Rkh;
use App\Models\RefApprovalStatus;
use App\Models\RefSourceKategori;
use App\Models\RefStatusOutcome;
use App\Models\RefStatusProses;
use App\Support\ApprovalStatus;
use App\Support\SourceKategori;
use App\Support\StatusOutcome;
use App\Support\StatusProses;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RkhLifecycleService
{
    /*
    |--------------------------------------------------------------------------
    | CREATE INITIAL RKH
    |--------------------------------------------------------------------------
    */

    public function createInitial(
        array $payload
    ): Rkh {

        return DB::transaction(function () use ($payload) {

            /*
            |--------------------------------------------------------------------------
            | LOCK ACTIVE CHAIN
            |--------------------------------------------------------------------------
            */

            $activeRkh = Rkh::query()

                ->where(
                    'id_daprok',
                    $payload['id_daprok']
                )

                ->where(
                    'is_active',
                    true
                )

                ->lockForUpdate()

                ->first();

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            if ($activeRkh) {

                throw new RuntimeException(
                    'Masih terdapat RKH aktif pada daprok ini.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE
            |--------------------------------------------------------------------------
            */

            return Rkh::create([

                /*
                |--------------------------------------------------------------------------
                | OWNERSHIP
                |--------------------------------------------------------------------------
                */

                'id_user'
                => $payload['id_user'],

                'id_daprok'
                => $payload['id_daprok'],

                /*
                |--------------------------------------------------------------------------
                | PURPOSE
                |--------------------------------------------------------------------------
                */

                'id_ref_tujuan_visit'
                => $payload['id_ref_tujuan_visit'],

                /*
                |--------------------------------------------------------------------------
                | PLANNING
                |--------------------------------------------------------------------------
                */

                'tanggal_rencana_pelaksanaan'
                => $payload['tanggal_rencana_pelaksanaan'],

                'target_kunjungan'
                => $payload['target_kunjungan'] ?? null,

                'target_output'
                => $payload['target_output'] ?? null,

                'estimasi_prospek'
                => $payload['estimasi_prospek'] ?? 0,

                'tipe_nilai_estimasi_prospek'
                => $payload['tipe_nilai_estimasi_prospek'] ?? null,

                /*
                |--------------------------------------------------------------------------
                | CHAIN
                |--------------------------------------------------------------------------
                */

                'id_parent_rkh'
                => null,

                'level_follow_up'
                => 0,

                /*
                |--------------------------------------------------------------------------
                | SOURCE
                |--------------------------------------------------------------------------
                */

                'id_ref_source_kategori'
                => $this->sourceKategoriId(
                        SourceKategori::PIPELINE
                    ),

                /*
                |--------------------------------------------------------------------------
                | PROCESS
                |--------------------------------------------------------------------------
                */

                'id_ref_status_proses'
                => $this->statusProsesId(
                        StatusProses::TERJADWAL
                    ),

                'id_ref_status_outcome'
                => $this->statusOutcomeId(
                        StatusOutcome::NORMAL
                    ),

                /*
                |--------------------------------------------------------------------------
                | APPROVAL
                |--------------------------------------------------------------------------
                */

                'id_ref_approval_status'
                => ApprovalStatus::PENDING,

                /*
                |--------------------------------------------------------------------------
                | ACTIVE
                |--------------------------------------------------------------------------
                */

                'is_active'
                => true,
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE FOLLOW UP
    |--------------------------------------------------------------------------
    */

    public function createFollowUp(
        Rkh $rkh,
        string $sourceKategori,
        string $tanggalRencana
    ): Rkh {

        return DB::transaction(function () use ($rkh, $sourceKategori, $tanggalRencana) {

            /*
            |--------------------------------------------------------------------------
            | LOCK CURRENT RKH
            |--------------------------------------------------------------------------
            */

            $lockedRkh = Rkh::query()

                ->where('id', $rkh->id)

                ->lockForUpdate()

                ->first();

            if (!$lockedRkh) {

                throw new RuntimeException(
                    'RKH tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | LOCK ACTIVE CHAIN
            |--------------------------------------------------------------------------
            */

            $activeRkh = Rkh::query()

                ->where(
                    'id_daprok',
                    $lockedRkh->id_daprok
                )

                ->where(
                    'is_active',
                    true
                )

                ->lockForUpdate()

                ->first();

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            if (
                !$activeRkh
                ||
                $activeRkh->id !== $lockedRkh->id
            ) {

                throw new RuntimeException(
                    'RKH aktif tidak valid.'
                );
            }

            if (!$lockedRkh->is_active) {

                throw new RuntimeException(
                    'RKH sudah tidak aktif.'
                );
            }

            if (
                $lockedRkh->id_ref_status_outcome
                === StatusOutcome::CLOSING
            ) {

                throw new RuntimeException(
                    'RKH closing tidak dapat di-follow up.'
                );
            }

            if (
                $lockedRkh->id_ref_status_outcome
                === StatusOutcome::LIST_MERAH
            ) {

                throw new RuntimeException(
                    'RKH list merah tidak dapat di-follow up.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | MAX FOLLOW UP
            |--------------------------------------------------------------------------
            */

            if (
                $lockedRkh->level_follow_up >= 2
            ) {

                $this->markAsListMerah(
                    $lockedRkh
                );

                throw new RuntimeException(
                    'Batas maksimal follow up tercapai.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CLOSE CURRENT
            |--------------------------------------------------------------------------
            */

            $this->closeAsNormal(
                $lockedRkh
            );

            /*
            |--------------------------------------------------------------------------
            | CREATE NEXT
            |--------------------------------------------------------------------------
            */

            return Rkh::create([

                /*
                |--------------------------------------------------------------------------
                | OWNERSHIP
                |--------------------------------------------------------------------------
                */

                'id_user'
                => $lockedRkh->id_user,

                'id_daprok'
                => $lockedRkh->id_daprok,

                /*
                |--------------------------------------------------------------------------
                | CHAIN
                |--------------------------------------------------------------------------
                */

                'id_parent_rkh'
                => $lockedRkh->id,

                'level_follow_up'
                => $lockedRkh->level_follow_up + 1,

                /*
                |--------------------------------------------------------------------------
                | PURPOSE
                |--------------------------------------------------------------------------
                */

                'id_ref_tujuan_visit'
                => $lockedRkh->id_ref_tujuan_visit,

                /*
                |--------------------------------------------------------------------------
                | SOURCE
                |--------------------------------------------------------------------------
                */

                'id_ref_source_kategori'
                => $this->sourceKategoriId(
                        $sourceKategori
                    ),

                /*
                |--------------------------------------------------------------------------
                | PLANNING
                |--------------------------------------------------------------------------
                */

                'tanggal_rencana_pelaksanaan'
                => $tanggalRencana,

                'target_kunjungan'
                => $lockedRkh->target_kunjungan,

                'target_output'
                => $lockedRkh->target_output,

                'estimasi_prospek'
                => $lockedRkh->estimasi_prospek,

                'tipe_nilai_estimasi_prospek'
                => $lockedRkh->tipe_nilai_estimasi_prospek,

                /*
                |--------------------------------------------------------------------------
                | PROCESS
                |--------------------------------------------------------------------------
                */
                'id_ref_status_proses'
                => $this->statusProsesId(
                        StatusProses::TERJADWAL
                    ),

                'id_ref_status_outcome'
                => $this->statusOutcomeId(
                        StatusOutcome::NORMAL
                    ),

                /*
                |--------------------------------------------------------------------------
                | APPROVAL
                |--------------------------------------------------------------------------
                */

                'id_ref_approval_status'
                => $this->approvalStatusId(
                        ApprovalStatus::PENDING
                    ),

                /*
                |--------------------------------------------------------------------------
                | ACTIVE
                |--------------------------------------------------------------------------
                */

                'is_active'
                => true,
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSE AS NORMAL
    |--------------------------------------------------------------------------
    */

    public function closeAsNormal(
        Rkh $rkh
    ): void {

        $rkh->update([

            'id_ref_status_proses'
            => $this->statusProsesId(
                    StatusProses::SELESAI
                ),

            'id_ref_status_outcome'
            => $this->statusOutcomeId(
                    StatusOutcome::NORMAL
                ),

            'is_active'
            => false,

            'closed_at'
            => now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MARK AS CLOSING
    |--------------------------------------------------------------------------
    */

    public function markAsClosing(
        Rkh $rkh,
        ?string $closedBy = null
    ): void {

        $rkh->update([

            'id_ref_status_proses'
            => $this->statusProsesId(
                    StatusProses::SELESAI
                ),

            'id_ref_status_outcome'
            => $this->statusOutcomeId(
                    StatusOutcome::CLOSING
                ),

            'is_active'
            => false,

            'closed_by'
            => $closedBy,

            'closed_at'
            => now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MARK AS LIST MERAH
    |--------------------------------------------------------------------------
    */

    public function markAsListMerah(
        Rkh $rkh,
        ?string $closedBy = null
    ): void {

        $rkh->update([

            'id_ref_status_proses'
            => $this->statusProsesId(
                    StatusProses::SELESAI
                ),

            'id_ref_status_outcome'
            => $this->statusOutcomeId(
                    StatusOutcome::LIST_MERAH
                ),

            'is_active'
            => false,

            'closed_by'
            => $closedBy,

            'closed_at'
            => now(),
        ]);
    }

    protected function approvalStatusId(
        string $kodeStatus
    ): string {

        return RefApprovalStatus::query()

            ->where(
                'kode_status',
                $kodeStatus
            )

            ->value('id')

            ?? throw new RuntimeException(
                "Approval status {$kodeStatus} tidak ditemukan."
            );
    }

    protected function statusProsesId(
        string $kodeStatus
    ): string {

        return RefStatusProses::query()

            ->where(
                'kode_status',
                $kodeStatus
            )

            ->value('id')

            ?? throw new RuntimeException(
                "Status proses {$kodeStatus} tidak ditemukan."
            );
    }

    protected function statusOutcomeId(
        string $kodeOutcome
    ): string {

        return RefStatusOutcome::query()

            ->where(
                'kode_outcome',
                $kodeOutcome
            )

            ->value('id')

            ?? throw new RuntimeException(
                "Status outcome {$kodeOutcome} tidak ditemukan."
            );
    }

    protected function sourceKategoriId(
        string $kodeSource
    ): string {

        return RefSourceKategori::query()

            ->where(
                'kode_source',
                $kodeSource
            )

            ->value('id')

            ?? throw new RuntimeException(
                "Source kategori {$kodeSource} tidak ditemukan."
            );
    }
}