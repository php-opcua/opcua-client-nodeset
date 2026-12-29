<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

/**
 * DTO for the RfidScanResult structured data type.
 *
 * @generated
 */
readonly class RfidScanResult
{
    public function __construct(
        public ?string $CodeType,
        public ScanData $ScanData,
        public ?\DateTimeImmutable $Timestamp,
        public ?Location $Location,
        public array $Sighting,
    ) {
    }
}
