<?php

namespace App\Http\Controllers;

class SupervisorExportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Export Excel
    |--------------------------------------------------------------------------
    */

    public function salesExcel()
    {
        return response()->download(
            storage_path('app/public/dummy-sales.xlsx')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Export PDF
    |--------------------------------------------------------------------------
    */

    public function salesPdf()
    {
        return response()->download(
            storage_path('app/public/dummy-sales.pdf')
        );
    }
}