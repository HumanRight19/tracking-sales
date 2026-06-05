<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLkhRequest;
use App\Services\Lkh\SubmitLkhService;

class LkhController extends Controller
{
    public function store(StoreLkhRequest $request, SubmitLkhService $service)
    {
        $lkh = $service->handle(
            $request->validated()
        );

        return back()->with('success', 'LKH berhasil disimpan');
    }
}