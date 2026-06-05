<?php

namespace App\DTOs\Evidence;

class EvidenceValidationResult
{
    public function __construct(

        public bool $isValid,

        public bool $isSuspicious,

        public array $fraudFlags = [],

        public array $metadata = [],

        public ?string $suspiciousLevel = null,

        public ?string $validationNote = null,
    ) {
    }
}