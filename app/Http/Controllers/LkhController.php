<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Rkh;
use App\Models\Lkh;
use App\Models\BuktiKunjunganLkh;
use App\Models\OutputPipeline;
use App\Models\FuUlangReject;

use App\Services\GeoService;
use App\Services\RkhService;
use App\Services\AuditService;

use App\Http\Requests\StoreLkhRequest;

class LkhController extends Controller
{
    public function store(StoreLkhRequest $request)
    {

        $data = $request->validated();

        DB::transaction(function () use ($request) {

            $geo = app(GeoService::class);

            $audit = app(AuditService::class);
            // =========================
            // LOCK RKH
            // =========================
            $rkh = Rkh::with('daprok')->lockForUpdate()->findOrFail($request->id_rkh);

            $this->authorize('access', $rkh);

            // =========================
            // VALIDASI BISNIS
            // =========================
            if (now()->toDateString() < $rkh->tanggal_rencana_pelaksanaan) {
                throw new \Exception('Belum hari pelaksanaan');
            }

            if ($rkh->lkh) {
                throw new \Exception('LKH sudah ada');
            }

            if (in_array($rkh->statusOutcome?->status_outcome, ['closing', 'list_merah'])) {
                throw new \Exception('RKH sudah selesai');
            }

            // =========================
            // VALIDASI KHUSUS KATEGORI
            // =========================
            if (
                in_array($request->kategori, ['hot', 'warm']) &&
                !$request->id_ref_tindak_lanjut_pipeline
            ) {
                throw new \Exception('Pipeline wajib diisi');
            }

            if ($request->kategori === 'cold' && !$request->tindak_lanjut) {
                throw new \Exception('FU ulang wajib diisi');
            }

            // =========================
            // VALIDASI KOORDINAT
            // =========================
            $geo->validateCoordinate($request->latitude, $request->longitude);

            // =========================
            // GEOFENCE VALIDATION
            // =========================
            [$latTarget, $lngTarget] = $rkh->daprok->getLatLng();

            if (!$latTarget || !$lngTarget) {
                throw new \Exception('Lokasi daprok belum diset');
            }

            $geo->validateGeofence(
                $request->latitude,
                $request->longitude,
                $latTarget,
                $lngTarget
            );

            // =========================
            // VALIDASI ANTI FAKE GPS
            // =========================

            // 1. akurasi GPS buruk
            if ($request->akurasi_gps && $request->akurasi_gps > 50) {
                throw new \Exception('Akurasi GPS buruk (indikasi fake GPS)');
            }

            // 2. loncat lokasi tidak wajar (opsional, jika ada history)
            $lastBukti = BuktiKunjunganLkh::whereHas('lkh', function ($q) use ($rkh) {
                $q->where('id_rkh', $rkh->id);
            })->latest('timestamp')->first();

            if ($lastBukti) {

                // SPEED
                $geo->validateSpeed(
                    $lastBukti->latitude,
                    $lastBukti->longitude,
                    $lastBukti->timestamp,
                    $request->latitude,
                    $request->longitude
                );

                // LOMPAT LOKASI
                $distanceJump = $geo->distance(
                    $lastBukti->latitude,
                    $lastBukti->longitude,
                    $request->latitude,
                    $request->longitude
                );

                if ($distanceJump > config('geofence.max_jump_meter', 2000)) {
                    throw new \Exception('Perpindahan tidak wajar');
                }
            }

            // =========================
            // CREATE LKH
            // =========================
            $lkh = Lkh::create([
                'id_rkh' => $rkh->id,
                'tanggal_waktu' => now(),
                'jenis_aktivitas' => $request->jenis_aktivitas,
                'hasil_kunjungan' => $request->hasil_kunjungan,
                'kategori' => $request->kategori,
                'jumlah_prospek' => $request->jumlah_prospek,
                'estimasi_booking_rp' => $request->estimasi_booking_rp,
                'is_closing' => $request->tindak_lanjut === 'closing' ? 'ya' : 'tidak',
            ]);

            // =========================
            // PIPELINE / FU ULANG
            // =========================
            if (in_array($request->kategori, ['hot', 'warm'])) {

                OutputPipeline::create([
                    'id_lkh' => $lkh->id,
                    'tanggal_waktu' => now(),
                    'tanggal_follow_up' => $request->tanggal_follow_up,
                    'id_ref_tindak_lanjut_pipeline' => $request->id_ref_tindak_lanjut_pipeline,
                ]);
            }

            if ($request->kategori === 'cold') {

                FuUlangReject::create([
                    'id_lkh' => $lkh->id,
                    'tanggal_waktu' => now(),
                    'tanggal_follow_up' => $request->tanggal_follow_up,
                    'tindak_lanjut_fu_ulang' => $request->tindak_lanjut,
                    'alasan_penolakan' => $request->alasan_penolakan,
                ]);
            }

            // =========================
            // SIMPAN FOTO
            // =========================
            $path = $request->file('foto')->store('bukti', 'public');

            // =========================
            // SIMPAN BUKTI
            // =========================
            BuktiKunjunganLkh::create([
                'id_lkh' => $lkh->id,
                'foto_path' => $path,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'akurasi_gps' => $request->akurasi_gps,
                'timestamp' => now(),
            ]);

            // =========================
            // AUDIT LOG
            // =========================
            $audit->log('create_lkh', [
                'id_rkh' => $rkh->id,
                'kategori' => $request->kategori
            ]);

            // =========================
            // TRIGGER RKH SERVICE
            // =========================
            $service = app(RkhService::class);

            if (in_array($request->kategori, ['hot', 'warm'])) {

                if ($request->tindak_lanjut === 'closing') {
                    $service->handleClosing($rkh->id);

                } elseif ($request->tindak_lanjut === 'reject') {
                    $service->handleReject($rkh->id);

                } else {
                    $service->handleFollowUp([
                        'id_rkh' => $rkh->id,
                        'tanggal_follow_up' => $request->tanggal_follow_up,
                        'id_ref_tujuan_followup' => $request->id_ref_tujuan_followup,
                        'source_kategori' => 'pipeline',
                    ]);
                }
            }

            if ($request->kategori === 'cold') {

                if ($request->tindak_lanjut === 'closing') {
                    $service->handleClosing($rkh->id);

                } elseif ($request->tindak_lanjut === 'reject') {
                    $service->handleReject($rkh->id);

                } else {
                    $service->handleFollowUp([
                        'id_rkh' => $rkh->id,
                        'tanggal_follow_up' => $request->tanggal_follow_up,
                        'id_ref_tujuan_followup' => $request->id_ref_tujuan_followup,
                        'source_kategori' => 'cold',
                    ]);
                }
            }
        });

        return back()->with('success', 'LKH berhasil disimpan');
    }
}