<?php

namespace App\Services\Monitoring;

use App\Models\Rkh;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MonitoringTimelineService
{
    /**
     * =========================================================================
     * GET FULL TIMELINE
     * =========================================================================
     */
    public function getTimeline(
        string $rkhId
    ): array {

        $rkh = Rkh::query()

            ->with([
                'user',
                'daprok',
                'approvalStatus',
                'statusProses',
                'statusOutcome',
                'parent',
                'children',
                'lkh',
            ])

            ->find($rkhId);

        if (!$rkh) {

            throw new ModelNotFoundException(
                'RKH tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CARI ROOT FOLLOW UP
        |--------------------------------------------------------------------------
        */

        $root = $this->findRootNode($rkh);

        /*
        |--------------------------------------------------------------------------
        | LOAD SEMUA DESCENDANT
        |--------------------------------------------------------------------------
        */

        $timeline = [];

        $this->buildTimeline(
            $root,
            $timeline
        );

        return $timeline;
    }

    /**
     * =========================================================================
     * ROOT NODE
     * =========================================================================
     */
    protected function findRootNode(
        Rkh $rkh
    ): Rkh {

        $current = $rkh;

        while ($current->id_parent_rkh) {

            $parent = Rkh::query()

                ->with([
                    'user',
                    'daprok',
                    'approvalStatus',
                    'statusProses',
                    'statusOutcome',
                    'lkh',
                ])

                ->find(
                    $current->id_parent_rkh
                );

            if (!$parent) {
                break;
            }

            $current = $parent;
        }

        return $current;
    }

    /**
     * =========================================================================
     * BUILD RECURSIVE TIMELINE
     * =========================================================================
     */
    protected function buildTimeline(
        Rkh $rkh,
        array &$timeline
    ): void {

        $timeline[] = $this->transformNode(
            $rkh
        );

        /** @var Collection<int, Rkh> $children */
        $children = Rkh::query()
            ->with([
                'user',
                'daprok',
                'approvalStatus',
                'statusProses',
                'statusOutcome',
                'lkh',
            ])
            ->where(
                'id_parent_rkh',
                $rkh->id
            )
            ->orderBy('level_follow_up')
            ->get();

        foreach ($children as $child) {

            $this->buildTimeline(
                $child,
                $timeline
            );
        }
    }

    /**
     * =========================================================================
     * NODE TRANSFORMER
     * =========================================================================
     */
    protected function transformNode(
        Rkh $rkh
    ): array {

        return [

            /*
            |--------------------------------------------------------------------------
            | IDENTITAS
            |--------------------------------------------------------------------------
            */

            'id' => $rkh->id,

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP
            |--------------------------------------------------------------------------
            */

            'level_follow_up' =>
                $rkh->level_follow_up,

            /*
            |--------------------------------------------------------------------------
            | SALES
            |--------------------------------------------------------------------------
            */

            'sales' =>
                $rkh->user?->nama_user,

            /*
            |--------------------------------------------------------------------------
            | INSTANSI
            |--------------------------------------------------------------------------
            */

            'instansi' =>
                $rkh->daprok?->nama_instansi,

            /*
            |--------------------------------------------------------------------------
            | TANGGAL
            |--------------------------------------------------------------------------
            */

            'tanggal_rencana' =>

                optional(
                    $rkh->tanggal_rencana_pelaksanaan
                )
                        ?->format('d M Y'),

            /*
            |--------------------------------------------------------------------------
            | APPROVAL
            |--------------------------------------------------------------------------
            */

            'approval_status' =>
                $rkh->approvalStatus?->kode_status,

            /*
            |--------------------------------------------------------------------------
            | STATUS PROSES
            |--------------------------------------------------------------------------
            */

            'status_proses' =>
                $rkh->statusProses?->kode_status,

            /*
            |--------------------------------------------------------------------------
            | STATUS OUTCOME
            |--------------------------------------------------------------------------
            */

            'status_outcome' =>
                $rkh->statusOutcome?->kode_status,

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP TRACKING
            |--------------------------------------------------------------------------
            */

            'last_follow_up_at' =>

                optional(
                    $rkh->last_follow_up_at
                )
                        ?->format(
                        'd M Y H:i'
                    ),

            /*
            |--------------------------------------------------------------------------
            | LKH
            |--------------------------------------------------------------------------
            */

            'has_lkh' =>
                $rkh->lkh !== null,

            'submitted_lkh_at' =>

                optional(
                    $rkh->lkh?->submitted_at
                )
                        ?->format(
                        'd M Y H:i'
                    ),

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            'is_validated' =>
                $rkh->lkh?->is_validated,

            'is_mock_location' =>
                $rkh->lkh?->is_mock_location,

            /*
            |--------------------------------------------------------------------------
            | TIMELINE TYPE
            |--------------------------------------------------------------------------
            */

            'timeline_type' =>
                $this->resolveTimelineType(
                    $rkh
                ),
        ];
    }

    /**
     * =========================================================================
     * TIMELINE LABEL
     * =========================================================================
     */
    protected function resolveTimelineType(
        Rkh $rkh
    ): string {

        if (
            $rkh->statusOutcome?->kode_status
            === 'CLOSING'
        ) {

            return 'closing';
        }

        if (
            $rkh->statusOutcome?->kode_status
            === 'LIST_MERAH'
        ) {

            return 'failed';
        }

        if ($rkh->lkh) {

            return 'visited';
        }

        return 'planned';
    }

    /**
     * =========================================================================
     * GET DIRECT CHILDREN
     * =========================================================================
     */
    public function getChildren(
        string $rkhId
    ): Collection {

        return Rkh::query()

            ->with([
                'user',
                'daprok',
                'approvalStatus',
                'statusProses',
                'statusOutcome',
                'lkh',
            ])

            ->where(
                'id_parent_rkh',
                $rkhId
            )

            ->orderBy(
                'level_follow_up'
            )

            ->get();
    }

    /**
     * =========================================================================
     * GET PARENT CHAIN
     * =========================================================================
     */
    public function getParentChain(
        string $rkhId
    ): array {

        $chain = [];

        $current = Rkh::find($rkhId);

        while (
            $current &&
            $current->id_parent_rkh
        ) {

            $current = Rkh::query()

                ->with([
                    'user',
                    'daprok',
                ])

                ->find(
                    $current->id_parent_rkh
                );

            if ($current) {

                array_unshift(
                    $chain,
                    $this->transformNode(
                        $current
                    )
                );
            }
        }

        return $chain;
    }
}