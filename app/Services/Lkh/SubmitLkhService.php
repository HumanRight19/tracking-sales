<?php

namespace App\Services\Lkh;

use App\DTOs\Evidence\EvidenceValidationData;
use App\DTOs\Geo\GeoValidationData;

use App\Models\Lkh;
use App\Models\Rkh;
use App\Models\BuktiKunjunganLkh;
use App\Models\OutputPipeline;
use App\Models\FuUlangReject;

use App\Services\Evidence\EvidenceValidationService;
use App\Services\Geo\GeoValidationService;
use App\Services\Rkh\RkhLifecycleService;
use App\Services\Activity\LogActivityService;

use App\Support\LkhKategori;
use App\Support\SourceKategori;
use App\Support\StatusProses;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubmitLkhService
{
    public function __construct(
        protected RkhLifecycleService $rkhLifecycleService,
        protected EvidenceValidationService $evidenceValidationService,
        protected GeoValidationService $geoValidationService,
        protected LogActivityService $logActivityService,
    ) {
    }

    public function handle(array $payload): Lkh
    {
        return DB::transaction(function () use ($payload) {

            /*
            |--------------------------------------------------------------------------
            | LOCK RKH
            |--------------------------------------------------------------------------
            */

            $rkh = Rkh::query()
                ->with(['user', 'daprok'])
                ->where('id', $payload['id_rkh'])
                ->lockForUpdate()
                ->first();

            if (!$rkh instanceof Rkh) {
                throw new RuntimeException(
                    'RKH bukan Eloquent Model. Tipe: ' . get_debug_type($rkh)
                );
            }
            if (!$rkh) {
                throw new RuntimeException('RKH tidak ditemukan.');
            }

            if (!$rkh->is_active) {
                throw new RuntimeException('RKH sudah tidak aktif.');
            }

            if ($rkh->isClosing()) {
                throw new RuntimeException('RKH sudah closing.');
            }

            if ($rkh->isListMerah()) {
                throw new RuntimeException('RKH sudah list merah.');
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI HARI PELAKSANAAN
            |--------------------------------------------------------------------------
            */

            if (
                now()->startOfDay()->lt(
                    \Illuminate\Support\Carbon::parse($rkh->tanggal_rencana_pelaksanaan)->startOfDay()
                )
            ) {
                throw new RuntimeException('LKH belum dapat diisi sebelum hari pelaksanaan.');
            }

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE LKH
            |--------------------------------------------------------------------------
            */

            if ($rkh->lkh()->exists()) {
                throw new RuntimeException('LKH sudah dibuat untuk RKH ini.');
            }

            /*
            |--------------------------------------------------------------------------
            | EVIDENCE VALIDATION
            |--------------------------------------------------------------------------
            */

            $evidenceResult = $this->evidenceValidationService->validate(
                new EvidenceValidationData(
                    user: $rkh->user,
                    daprok: $rkh->daprok,
                    sha256Hash: $payload['sha256_hash'],
                    latitude: (float) $payload['latitude'],
                    longitude: (float) $payload['longitude'],
                    exif: $payload['exif'] ?? null,
                )
            );

            if (!$evidenceResult->isValid) {
                throw new RuntimeException('Bukti kunjungan tidak valid (fraud terdeteksi).');
            }

            /*
            |--------------------------------------------------------------------------
            | GEO VALIDATION
            |--------------------------------------------------------------------------
            */

            $geoResult = $this->geoValidationService->validate(
                new GeoValidationData(
                    daprok: $rkh->daprok,
                    latitude: $payload['latitude'],
                    longitude: $payload['longitude'],
                    exif: $payload['exif'] ?? null,
                ),
                $rkh->user
            );

            if (!$geoResult['is_valid']) {
                throw new RuntimeException('Lokasi kunjungan tidak valid.');
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE LKH
            |--------------------------------------------------------------------------
            */

            $lkh = Lkh::create([
                'id_rkh' => $rkh->id,
                'visited_at' => now(),
                'submitted_at' => now(),

                'id_ref_kategori_lkh' => $payload['id_ref_kategori_lkh'],
                'hasil_kunjungan' => $payload['hasil_kunjungan'],

                'jumlah_prospek' => $payload['jumlah_prospek'] ?? null,
                'estimasi_booking_rp' => $payload['estimasi_booking_rp'] ?? null,

                'latitude' => $payload['latitude'],
                'longitude' => $payload['longitude'],
                'akurasi_gps_meter' => $payload['akurasi_gps_meter'] ?? null,

                'jarak_dari_target_meter' => $geoResult['distance_meter'] ?? null,

                'is_mock_location' => $payload['is_mock_location'] ?? false,
                'device_platform' => $payload['device_platform'] ?? null,
                'device_model' => $payload['device_model'] ?? null,

                'is_validated' => true,
                'validated_at' => now(),
                'validated_by' => $rkh->id_user,
            ]);

            /*
            |--------------------------------------------------------------------------
            | BUKTI KUNJUNGAN (MULTI SUPPORT READY)
            |--------------------------------------------------------------------------
            */

            BuktiKunjunganLkh::create([
                'id_lkh' => $lkh->id,

                'file_disk' => $payload['file_disk'],
                'file_directory' => $payload['file_directory'] ?? null,
                'file_name' => $payload['file_name'],
                'file_extension' => $payload['file_extension'] ?? null,
                'mime_type' => $payload['mime_type'],
                'file_size' => $payload['file_size'],

                'original_file_name' => $payload['original_file_name'],
                'sha256_hash' => $payload['sha256_hash'],

                'image_width' => $payload['image_width'] ?? null,
                'image_height' => $payload['image_height'] ?? null,

                'latitude' => $payload['latitude'],
                'longitude' => $payload['longitude'],
                'akurasi_gps_meter' => $payload['akurasi_gps_meter'] ?? null,

                'captured_at' => $payload['captured_at'] ?? now(),
                'uploaded_at' => now(),

                'device_platform' => $payload['device_platform'] ?? null,
                'device_browser' => $payload['device_browser'] ?? null,
                'device_ip' => $payload['device_ip'] ?? null,
                'user_agent' => $payload['user_agent'] ?? null,

                'is_valid' => $evidenceResult->isValid,
                'is_suspicious' => $evidenceResult->isSuspicious,
                'validation_note' => $evidenceResult->validationNote,

                'validated_by' => $rkh->id_user,
                'validated_at' => now(),

                'fraud_flags' => $evidenceResult->fraudFlags,
                'validation_metadata' => $evidenceResult->metadata,
                'exif_metadata' => $payload['exif'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | UPDATE RKH STATUS
            |--------------------------------------------------------------------------
            */

            $rkh->update([
                'id_ref_status_proses' => StatusProses::SELESAI,
            ]);

            /*
            |--------------------------------------------------------------------------
            | PIPELINE FLOW (HOT / WARM)
            |--------------------------------------------------------------------------
            */

            if (
                in_array($payload['id_ref_kategori_lkh'], [
                    LkhKategori::HOT,
                    LkhKategori::WARM,
                ])
            ) {

                OutputPipeline::create([
                    'id_lkh' => $lkh->id,
                    'tanggal_waktu' => now(),
                    'tanggal_follow_up' => $payload['tanggal_follow_up'] ?? null,
                    'id_ref_tindak_lanjut_pipeline' => $payload['id_ref_tindak_lanjut_pipeline'] ?? null,
                ]);

                if ($rkh->hasReachedMaxFollowUp()) {
                    $this->rkhLifecycleService->markAsListMerah($rkh, $rkh->id_user);
                    return $lkh;
                }

                $newRkh = $this->rkhLifecycleService->createFollowUp(
                    $rkh,
                    SourceKategori::PIPELINE,
                    $payload['tanggal_follow_up']
                );

                $this->logActivityService->log(
                    'PIPELINE_FOLLOW_UP_CREATED',
                    $rkh->user,
                    $newRkh,
                    [
                        'old_rkh' => $rkh->id,
                        'new_rkh' => $newRkh->id,
                    ]
                );

                return $lkh;
            }

            /*
            |--------------------------------------------------------------------------
            | COLD FLOW
            |--------------------------------------------------------------------------
            */

            if ($payload['id_ref_kategori_lkh'] === LkhKategori::COLD) {

                FuUlangReject::create([
                    'id_lkh' => $lkh->id,
                    'tanggal_waktu' => now(),
                    'tanggal_follow_up' => $payload['tanggal_follow_up'] ?? null,
                    'tindak_lanjut_fu_ulang' => $payload['tindak_lanjut_fu_ulang'] ?? 'fu_ulang',
                    'alasan_penolakan' => $payload['alasan_penolakan'] ?? null,
                ]);

                if ($rkh->hasReachedMaxFollowUp()) {
                    $this->rkhLifecycleService->markAsListMerah($rkh, $rkh->id_user);
                    return $lkh;
                }

                $newRkh = $this->rkhLifecycleService->createFollowUp(
                    $rkh,
                    SourceKategori::COLD,
                    $payload['tanggal_follow_up']
                );

                $this->logActivityService->log(
                    'COLD_FOLLOW_UP_CREATED',
                    $rkh->user,
                    $newRkh,
                    [
                        'old_rkh' => $rkh->id,
                        'new_rkh' => $newRkh->id,
                    ]
                );

                return $lkh;
            }

            throw new RuntimeException('Kategori LKH tidak valid.');
        });
    }
}