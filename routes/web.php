<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LkhController;
use App\Http\Controllers\SupervisorExportController;

use App\Http\Controllers\Supervisor\ApprovalRkhController;
use App\Http\Controllers\Supervisor\SupervisorDashboardController;
use App\Http\Controllers\Supervisor\MonitoringRkhController;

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

            Route::get(

                '/approval/{rkh}/history',

                [
                    ApprovalRkhController::class,
                    'history'
                ]

            )->name(
                    'approval.history'
                );

            /*
            |--------------------------------------------------------------------------
            | APPROVAL ACTIONS
            |--------------------------------------------------------------------------
            */

            Route::prefix('approval')
                ->name('approval.')
                ->group(function () {

                    // Route::get('/', ...)->name('index');
        
                    Route::post(
                        '/approve',
                        [ApprovalRkhController::class, 'approve']
                    )->name('approve');

                    Route::post(
                        '/revision',
                        [ApprovalRkhController::class, 'revision']
                    )->name('revision');

                    Route::post(
                        '/reject',
                        [ApprovalRkhController::class, 'reject']
                    )->name('reject');

                    Route::get(
                        '/polling',
                        [ApprovalRkhController::class, 'polling']
                    )->name('polling');
                });

            /*
            |--------------------------------------------------------------------------
            | MONITORING
            |--------------------------------------------------------------------------
            */

            Route::prefix('monitoring')

                ->name('monitoring.')

                ->group(function () {

                    Route::get(
                        '/rkh',
                        [MonitoringRkhController::class, 'index']
                    )->name('rkh');

                    Route::get(
                        '/rkh/polling',
                        [MonitoringRkhController::class, 'polling']
                    )->name('rkh.polling');

                    Route::get(
                        '/rkh/{id}/timeline',
                        [MonitoringRkhController::class, 'timeline']
                    )->name('rkh.timeline');

                    Route::get(
                        '/rkh/{id}',
                        [MonitoringRkhController::class, 'show']
                    )->name('rkh.show');

                    Route::view(
                        '/lkh',
                        'supervisor.monitoring.lkh.index'
                    )->name('lkh');

                    Route::view(
                        '/map',
                        'supervisor.monitoring.map.index'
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