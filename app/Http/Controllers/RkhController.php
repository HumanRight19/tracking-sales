<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRkhRequest;
use App\Models\Rkh;
use App\Services\Rkh\RkhLifecycleService;
use App\Support\SourceKategori;
use Illuminate\Http\RedirectResponse;

class RkhController extends Controller
{
    public function __construct(
        protected RkhLifecycleService $rkhLifecycleService,
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | STORE INITIAL RKH
    |--------------------------------------------------------------------------
    */

    public function store(
        StoreRkhRequest $request
    ): RedirectResponse {

        $this->authorize(
            'create',
            Rkh::class
        );

        $this->rkhLifecycleService
            ->createInitial(

                $request->validated()
            );

        return back()->with(

            'success',

            'RKH berhasil dibuat.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE FOLLOW UP
    |--------------------------------------------------------------------------
    */

    public function followUp(
        StoreRkhRequest $request,
        Rkh $rkh
    ): RedirectResponse {

        $this->authorize(
            'update',
            $rkh
        );

        $this->rkhLifecycleService
            ->createFollowUp(

                rkh:
                $rkh,

                sourceKategori:
                $request->input(
                    'source_kategori',
                    SourceKategori::PIPELINE
                ),

                tanggalRencana:
                $request->input(
                    'tanggal_rencana_pelaksanaan'
                )
            );

        return back()->with(

            'success',

            'Follow up berhasil dibuat.'
        );
    }
}