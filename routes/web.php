<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LkhController;
use App\Http\Controllers\SupervisorExportController;

use App\Http\Controllers\Supervisor\ApprovalRkhController;
use App\Http\Controllers\Supervisor\SupervisorDashboardController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();

    if (!$user) {

        return redirect()->route('login');
    }

    if ($user->isSupervisor()) {

        return redirect()->route(
            'supervisor.dashboard'
        );
    }

    return redirect()->route(
        'sales.dashboard'
    );

})->middleware([

            'auth:sanctum',

            config('jetstream.auth_session'),

            'verified',

        ])->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/

Route::middleware([

    'auth:sanctum',

    config('jetstream.auth_session'),

    'verified',

])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | SALES
    |--------------------------------------------------------------------------
    */

    Route::prefix('sales')

        ->middleware([
            'role:ANALISIS_KONSUMTIF,STAF_PEMASAR,SRO_PRODUKTIF,TMS'
        ])

        ->name('sales.')

        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | DASHBOARD
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/dashboard',
                'dashboard'
            )->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | DAPROK
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/daprok',
                'sales.daprok.index'
            )->name('daprok.index');

            /*
            |--------------------------------------------------------------------------
            | RKH
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/rkh',
                'sales.rkh.index'
            )->name('rkh.index');

            /*
            |--------------------------------------------------------------------------
            | LKH
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/lkh',
                'sales.lkh.index'
            )->name('lkh.index');

            /*
            |--------------------------------------------------------------------------
            | STORE LKH
            |--------------------------------------------------------------------------
            */

            Route::post(
                '/lkh',
                [LkhController::class, 'store']
            )->name('lkh.store');
        });

    /*
|--------------------------------------------------------------------------
| SUPERVISOR
|--------------------------------------------------------------------------
*/

    Route::prefix('supervisor')

        ->middleware([
            'role:SUPERVISOR'
        ])

        ->name('supervisor.')

        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | DASHBOARD
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/dashboard',
                [SupervisorDashboardController::class, 'index']
            )->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | REALTIME DASHBOARD (LEGACY/FALLBACK)
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/dashboard/realtime',
                [SupervisorDashboardController::class, 'realtime']
            )->name('dashboard.realtime');

            /*
            |--------------------------------------------------------------------------
            | REALTIME DASHBOARD SECTIONS
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/dashboard/realtime/kpi',
                [SupervisorDashboardController::class, 'realtimeKpi']
            )->name('dashboard.realtime.kpi');

            Route::get(
                '/dashboard/realtime/approvals',
                [SupervisorDashboardController::class, 'realtimeApprovals']
            )->name('dashboard.realtime.approvals');

            Route::get(
                '/dashboard/realtime/activities',
                [SupervisorDashboardController::class, 'realtimeActivities']
            )->name('dashboard.realtime.activities');

            Route::get(
                '/dashboard/realtime/monitoring',
                [SupervisorDashboardController::class, 'realtimeMonitoring']
            )->name('dashboard.realtime.monitoring');

            /*
            |--------------------------------------------------------------------------
            | APPROVAL WORKSPACE
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/approval',
                [SupervisorDashboardController::class, 'approvalWorkspace']
            )->name('approval.index');

            /*
            |--------------------------------------------------------------------------
            | APPROVAL ACTIONS
            |--------------------------------------------------------------------------
            */

            Route::post(
                '/approval/approve',
                [ApprovalRkhController::class, 'approve']
            )->name('approval.approve');

            Route::post(
                '/approval/revision',
                [ApprovalRkhController::class, 'revision']
            )->name('approval.revision');

            Route::post(
                '/approval/reject',
                [ApprovalRkhController::class, 'reject']
            )->name('approval.reject');

            Route::get(
                '/approval/polling',
                [ApprovalRkhController::class, 'polling']
            )->name('approval.polling');

            /*
            |--------------------------------------------------------------------------
            | MONITORING
            |--------------------------------------------------------------------------
            */

            Route::prefix('monitoring')

                ->name('monitoring.')

                ->group(function () {

                    Route::view(
                        '/rkh',
                        'supervisor.monitoring.rkh'
                    )->name('rkh');

                    Route::view(
                        '/lkh',
                        'supervisor.monitoring.lkh'
                    )->name('lkh');

                    Route::view(
                        '/map',
                        'supervisor.monitoring.map'
                    )->name('map');
                });

            /*
            |--------------------------------------------------------------------------
            | SALES PERFORMANCE
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/sales',
                'supervisor.sales.index'
            )->name('sales.index');

            /*
            |--------------------------------------------------------------------------
            | ANALYTICS
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/analytics',
                'supervisor.analytics.index'
            )->name('analytics.index');

            /*
            |--------------------------------------------------------------------------
            | EXPORT
            |--------------------------------------------------------------------------
            */

            Route::prefix('export')

                ->name('export.')

                ->group(function () {

                    Route::get(
                        '/sales/excel',
                        [SupervisorExportController::class, 'salesExcel']
                    )->name('sales.excel');

                    Route::get(
                        '/sales/pdf',
                        [SupervisorExportController::class, 'salesPdf']
                    )->name('sales.pdf');
                });

            /*
            |--------------------------------------------------------------------------
            | NOTIFICATIONS
            |--------------------------------------------------------------------------
            */

            Route::view(
                '/partials/notifications',
                'supervisor.partials.notifications'
            )->name('partials.notifications');
        });
});