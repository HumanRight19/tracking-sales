<?php

namespace App\Services\Rkh;

use App\Models\Rkh;

class ApprovalHistoryService
{
    public function history(
        Rkh $rkh
    ): array {

        return $rkh

            ->approvalHistories()

            ->with([
                'user',
            ])

            ->get()

            ->map(

                function ($history) {

                    return [

                        'id'
                        => $history->id,

                        'action'
                        => $history->approval_action,

                        'note'
                        => $history->approval_note,

                        'actor'
                        => $history->user?->name,

                        'acted_at'
                        => $history->acted_at?->format(
                                'd M Y H:i'
                            ),
                    ];
                }

            )

            ->toArray();
    }
}