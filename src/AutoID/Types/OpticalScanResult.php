<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

use PhpOpcua\Client\Types\NodeId;

/**
 * DTO for the OpticalScanResult structured data type.
 *
 * @generated
 */
readonly class OpticalScanResult
{
    public function __construct(
        public ?string $CodeType,
        public ScanData $ScanData,
        public ?\DateTimeImmutable $Timestamp,
        public ?Location $Location,
        public ?float $Grade,
        public ?Position $Position,
        public ?string $Symbology,
        public ?NodeId $ImageId,
    ) {
    }
}
