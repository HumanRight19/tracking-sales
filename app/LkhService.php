<?php

namespace App\Services;

use App\Models\Rkh;
use App\Models\Lkh;
use App\Models\BuktiKunjunganLkh;
use App\Models\OutputPipeline;
use App\Models\FuUlangReject;
use Illuminate\Support\Facades\DB;

class LkhService
{
    protected GeoService $geo;
    protected AuditService $audit;
    protected RkhService $rkhService;

    public function __construct(
        GeoService $geo,
        AuditService $audit,
        RkhService $rkhService
    ) {
        $this->geo = $geo;
        $this->audit = $audit;
        $this->rkhService = $rkhService;
    }

    /**
     * =========================================================
     * MAIN ENTRY: CREATE LKH FULL FLOW
     * =========================================================
     */
    public function store(array $data, string $userId): Lkh
    {
        return DB::transaction(function () use ($data, $userId) {

            // =========================
            // LOCK RKH
            // =========================
            $rkh = Rkh::with('daprok')
                ->lockForUpdate()
                ->findOrFail($data['id_rkh']);

            // =========================
            // AUTH CHECK (POLICY LEVEL)
            // =========================
            if ($rkh->id_user !== $userId) {
                throw new \Exception('Unauthorized access RKH');
            }

            // =========================
            // BUSINESS VALIDATION
            // =========================
            $this->validateBusiness($rkh, $data);

            // =========================
            // GEO VALIDATION
            // =========================
            $this->validateGeo($rkh, $data);

            // =========================
            // CREATE LKH
            // =========================
            $lkh = $this->createLkh($rkh, $data);

            // =========================
            // PIPELINE / FU FLOW
            // =========================
            $this->handleFlow($lkh, $rkh, $data);

            // =========================
            // SAVE BUKTI
            // =========================
            $this->saveBukti($lkh, $data);

            // =========================
            // AUDIT LOG
            // =========================
            $this->audit->log('create_lkh', [
                'id_rkh' => $rkh->id,
                'id_lkh' => $lkh->id,
                'kategori' => $data['kategori'],
            ]);

            // =========================
            // RKH STATE UPDATE
            // =========================
            $this->handleRkhState($rkh, $data);

            return $lkh;
        });
    }

    // =========================================================
    // BUSINESS VALIDATION
    // =========================================================
    protected function validateBusiness(Rkh $rkh, array $data): void
    {
        if (now()->toDateString() < $rkh->tanggal_rencana_pelaksanaan) {
            throw new \Exception('Belum hari pelaksanaan');
        }

        if ($rkh->lkh) {
            throw new \Exception('LKH sudah ada');
        }

        if (in_array($rkh->statusOutcome?->status_outcome, ['closing', 'list_merah'])) {
            throw new \Exception('RKH sudah selesai');
        }

        if (in_array($data['kategori'], ['hot', 'warm']) && empty($data['id_ref_tindak_lanjut_pipeline'])) {
            throw new \Exception('Pipeline wajib diisi');
        }

        if ($data['kategori'] === 'cold' && empty($data['tindak_lanjut'])) {
            throw new \Exception('FU ulang wajib diisi');
        }
    }

    // =========================================================
    // GEO VALIDATION (ANTI FRAUD CORE)
    // =========================================================
    protected function validateGeo(Rkh $rkh, array $data): void
    {
        $this->geo->validateCoordinate($data['latitude'], $data['longitude']);

        [$lat, $lng] = $rkh->daprok->getLatLng();

        if (!$lat || !$lng) {
            throw new \Exception('Lokasi daprok belum diset');
        }

        $this->geo->validateGeofence(
            $data['latitude'],
            $data['longitude'],
            $lat,
            $lng
        );

        // GPS accuracy check
        if (!empty($data['akurasi_gps']) && $data['akurasi_gps'] > 50) {
            throw new \Exception('Akurasi GPS buruk (indikasi fake GPS)');
        }

        // SPEED / JUMP CHECK
        $lastBukti = $rkh->lkh?->buktiKunjungan()->latest('timestamp')->first();

        if ($lastBukti) {

            $this->geo->validateSpeed(
                $lastBukti->latitude,
                $lastBukti->longitude,
                $lastBukti->timestamp,
                $data['latitude'],
                $data['longitude']
            );

            $distance = $this->geo->distance(
                $lastBukti->latitude,
                $lastBukti->longitude,
                $data['latitude'],
                $data['longitude']
            );

            if ($distance > config('geofence.max_jump_meter', 2000)) {
                throw new \Exception('Perpindahan lokasi tidak wajar (anti spoofing)');
            }
        }
    }

    // =========================================================
    // CREATE LKH
    // =========================================================
    protected function createLkh(Rkh $rkh, array $data): Lkh
    {
        return Lkh::create([
            'id_rkh' => $rkh->id,
            'tanggal_waktu' => now(),
            'jenis_aktivitas' => $data['jenis_aktivitas'],
            'hasil_kunjungan' => $data['hasil_kunjungan'] ?? null,
            'kategori' => $data['kategori'],
            'jumlah_prospek' => $data['jumlah_prospek'] ?? null,
            'estimasi_booking_rp' => $data['estimasi_booking_rp'] ?? null,
            'is_closing' => ($data['tindak_lanjut'] ?? null) === 'closing' ? 'ya' : 'tidak',
        ]);
    }

    // =========================================================
    // PIPELINE / FU FLOW
    // =========================================================
    protected function handleFlow(Lkh $lkh, Rkh $rkh, array $data): void
    {
        if (in_array($data['kategori'], ['hot', 'warm'])) {

            OutputPipeline::create([
                'id_lkh' => $lkh->id,
                'tanggal_waktu' => now(),
                'tanggal_follow_up' => $data['tanggal_follow_up'] ?? null,
                'id_ref_tindak_lanjut_pipeline' => $data['id_ref_tindak_lanjut_pipeline'] ?? null,
            ]);
        }

        if ($data['kategori'] === 'cold') {

            FuUlangReject::create([
                'id_lkh' => $lkh->id,
                'tanggal_waktu' => now(),
                'tanggal_follow_up' => $data['tanggal_follow_up'] ?? null,
                'tindak_lanjut_fu_ulang' => $data['tindak_lanjut'] ?? null,
                'alasan_penolakan' => $data['alasan_penolakan'] ?? null,
            ]);
        }
    }

    // =========================================================
    // SAVE BUKTI KUNJUNGAN
    // =========================================================
    protected function saveBukti(Lkh $lkh, array $data): void
    {
        $path = $data['foto']->store('bukti', 'public');

        BuktiKunjunganLkh::create([
            'id_lkh' => $lkh->id,
            'foto_path' => $path,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'akurasi_gps' => $data['akurasi_gps'] ?? null,
            'timestamp' => now(),
        ]);
    }

    // =========================================================
    // UPDATE RKH STATE
    // =========================================================
    protected function handleRkhState(Rkh $rkh, array $data): void
    {
        $service = $this->rkhService;

        if ($data['tindak_lanjut'] === 'closing') {
            $service->handleClosing($rkh->id);

        } elseif ($data['tindak_lanjut'] === 'reject') {
            $service->handleReject($rkh->id);

        } else {
            $service->handleFollowUp([
                'id_rkh' => $rkh->id,
                'tanggal_follow_up' => $data['tanggal_follow_up'] ?? null,
                'id_ref_tujuan_followup' => $data['id_ref_tujuan_followup'] ?? null,
                'source_kategori' => in_array($data['kategori'], ['hot', 'warm']) ? 'pipeline' : 'cold',
            ]);
        }
    }
}