<?php

namespace App\Services\Evidence;

use App\Models\BuktiKunjunganLkh;

class DuplicateEvidenceService
{
    public function isDuplicate(
        string $sha256Hash,
    ): bool {

        return BuktiKunjunganLkh::query()

            ->where('sha256_hash', $sha256Hash)

            ->exists();
    }
}