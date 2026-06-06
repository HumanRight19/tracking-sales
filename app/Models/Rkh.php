<?php

namespace App\Models;

use App\Models\User;
use App\Models\Lkh;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use App\Models\ApprovalHistory;
use App\Models\DaprokMaster;
use App\Models\RefApprovalStatus;
use App\Models\RefSourceKategori;
use App\Models\RefStatusOutcome;
use App\Models\RefStatusProses;
use App\Models\RefTujuanVisit;
use Illuminate\Database\Eloquent\Builder;
use App\Support\ApprovalStatus;
use App\Support\StatusProses;
use App\Support\StatusOutcome;

class Rkh extends Model
{
    use HasUuid;

    protected $table = 'rkh';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    |
    | Hanya field input murni dari user.
    | Seluruh field lifecycle wajib dikontrol service.
    |
    */

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | OWNERSHIP
        |--------------------------------------------------------------------------
        */

        'id_user',

        'id_daprok',

        /*
        |--------------------------------------------------------------------------
        | VISIT PURPOSE
        |--------------------------------------------------------------------------
        */

        'id_ref_tujuan_visit',

        /*
        |--------------------------------------------------------------------------
        | PLANNING
        |--------------------------------------------------------------------------
        */

        'tanggal_rencana_pelaksanaan',

        'target_kunjungan',

        'target_output',

        'estimasi_prospek',

        'tipe_nilai_estimasi_prospek',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'tanggal_rencana_pelaksanaan'
        => 'date',

        'approved_at'
        => 'datetime',

        'closed_at'
        => 'datetime',

        'last_follow_up_at'
        => 'datetime',

        'is_active'
        => 'boolean',

        'is_locked'
        => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function lkh()
    {
        return $this->hasOne(
            Lkh::class,
            'id_rkh'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FOLLOW UP CHAIN
    |--------------------------------------------------------------------------
    */

    public function parent()
    {
        return $this->belongsTo(
            self::class,
            'id_parent_rkh'
        );
    }

    public function children()
    {
        return $this->hasMany(
            self::class,
            'id_parent_rkh'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DAPROK
    |--------------------------------------------------------------------------
    */

    public function daprok()
    {
        return $this->belongsTo(
            DaprokMaster::class,
            'id_daprok'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | USER
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PURPOSE
    |--------------------------------------------------------------------------
    */

    public function tujuanVisit()
    {
        return $this->belongsTo(
            RefTujuanVisit::class,
            'id_ref_tujuan_visit'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS
    |--------------------------------------------------------------------------
    */

    public function statusProses()
    {
        return $this->belongsTo(
            RefStatusProses::class,
            'id_ref_status_proses'
        );
    }

    public function statusOutcome()
    {
        return $this->belongsTo(
            RefStatusOutcome::class,
            'id_ref_status_outcome'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SOURCE
    |--------------------------------------------------------------------------
    */

    public function sourceKategori()
    {
        return $this->belongsTo(
            RefSourceKategori::class,
            'id_ref_source_kategori'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVAL
    |--------------------------------------------------------------------------
    */

    public function approvalStatus()
    {
        return $this->belongsTo(
            RefApprovalStatus::class,
            'id_ref_approval_status'
        );
    }

    public function approver()
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CLOSING
    |--------------------------------------------------------------------------
    */

    public function closer()
    {
        return $this->belongsTo(
            User::class,
            'closed_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVAL HISTORIES
    |--------------------------------------------------------------------------
    */

    public function approvalHistories()
    {
        return $this->hasMany(
            ApprovalHistory::class,
            'id_rkh'
        )
            ->orderByDesc('acted_at');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive(
        Builder $query
    ): Builder {

        return $query->where(
            'is_active',
            true
        );
    }

    public function scopeInactive(
        Builder $query
    ): Builder {

        return $query->where(
            'is_active',
            false
        );
    }

    public function scopePendingApproval(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'approvalStatus',

            fn($query) =>

            $query->where(
                'kode_status',
                ApprovalStatus::PENDING
            )
        );
    }

    public function scopeByStatusProses(
        Builder $query,
        string $statusProses
    ): Builder {

        return $query->where(
            'id_ref_status_proses',
            $statusProses
        );
    }

    public function scopeByStatusOutcome(
        Builder $query,
        string $statusOutcome
    ): Builder {

        return $query->where(
            'id_ref_status_outcome',
            $statusOutcome
        );
    }

    public function scopeBySourceKategori(
        Builder $query,
        string $sourceKategori
    ): Builder {

        return $query->where(
            'id_ref_source_kategori',
            $sourceKategori
        );
    }

    public function scopeByUser(
        Builder $query,
        string $userId
    ): Builder {

        return $query->where(
            'id_user',
            $userId
        );
    }

    public function scopeByDaprok(
        Builder $query,
        string $daprokId
    ): Builder {

        return $query->where(
            'id_daprok',
            $daprokId
        );
    }

    public function scopeToday(
        Builder $query
    ): Builder {

        return $query->whereDate(
            'tanggal_rencana_pelaksanaan',
            today()
        );
    }

    public function scopeTerjadwal(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusProses',

            fn($query) =>

            $query->where(
                'kode_status',
                StatusProses::TERJADWAL
            )
        );
    }

    public function scopeProses(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusProses',

            fn($query) =>

            $query->where(
                'kode_status',
                StatusProses::PROSES
            )
        );
    }

    public function scopeSelesai(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusProses',

            fn($query) =>

            $query->where(
                'kode_status',
                StatusProses::SELESAI
            )
        );
    }

    public function scopeJadwalUlang(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusProses',

            fn($query) =>

            $query->where(
                'kode_status',
                StatusProses::JADWAL_ULANG
            )
        );
    }

    public function scopeListMerah(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusOutcome',

            fn($query) =>

            $query->where(
                'kode_outcome',
                StatusOutcome::LIST_MERAH
            )
        );
    }

    public function scopeClosing(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusOutcome',

            fn($query) =>

            $query->where(
                'kode_outcome',
                StatusOutcome::CLOSING
            )
        );
    }

    public function scopeDibatalkan(
        Builder $query
    ): Builder {

        return $query->whereHas(

            'statusProses',

            fn($query) =>

            $query->where(
                'kode_status',
                StatusProses::DIBATALKAN
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isDibatalkan(): bool
    {
        return $this->statusProses?->kode_status
            === StatusProses::DIBATALKAN;
    }

    public function isClosing(): bool
    {
        return $this->statusOutcome?->kode_outcome
            === 'CLOSING';
    }

    public function isListMerah(): bool
    {
        return $this->statusOutcome?->kode_outcome
            === 'LIST_MERAH';
    }

    public function isPendingApproval(): bool
    {
        return $this->approvalStatus?->kode_status
            === ApprovalStatus::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->approvalStatus?->kode_status
            === ApprovalStatus::APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->approvalStatus?->kode_status
            === ApprovalStatus::REJECTED;
    }

    public function isRevision(): bool
    {
        return $this->approvalStatus?->kode_status
            === ApprovalStatus::REVISION;
    }

    public function isTerjadwal(): bool
    {
        return $this->statusProses?->kode_status
            === StatusProses::TERJADWAL;
    }

    public function isProses(): bool
    {
        return $this->statusProses?->kode_status
            === StatusProses::PROSES;
    }

    public function isSelesai(): bool
    {
        return $this->statusProses?->kode_status
            === StatusProses::SELESAI;
    }

    public function isJadwalUlang(): bool
    {
        return $this->statusProses?->kode_status
            === StatusProses::JADWAL_ULANG;
    }

    public function hasReachedMaxFollowUp(): bool
    {
        return $this->level_follow_up >= 2;
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}