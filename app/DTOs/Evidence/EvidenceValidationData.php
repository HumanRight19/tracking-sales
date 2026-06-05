<?php

namespace App\DTOs\Evidence;

use App\Models\DaprokMaster;
use App\Models\User;

class EvidenceValidationData
{
    public function __construct(

        public User $user,

        public DaprokMaster $daprok,

        public string $sha256Hash,

        public float $latitude,

        public float $longitude,

        public ?array $exif = null,
    ) {
    }
}