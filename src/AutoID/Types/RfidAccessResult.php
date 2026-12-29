<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

/**
 * DTO for the RfidAccessResult structured data type.
 *
 * @generated
 */
readonly class RfidAccessResult
{
    public function __construct(
        public ?string $CodeType,
        public ?ScanData $Identifier,
        public ?\DateTimeImmutable $Timestamp,
        public ?string $CodeTypeRWData,
        public ?ScanData $RWData,
        public ?int $Antenna,
        public ?int $CurrentPowerLevel,
        public ?int $PC,
        public ?string $Polarization,
        public ?int $Strength,
    ) {
    }
}
