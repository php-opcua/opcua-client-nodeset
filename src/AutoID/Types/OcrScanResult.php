<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

use PhpOpcua\Client\Types\NodeId;

/**
 * DTO for the OcrScanResult structured data type.
 *
 * @generated
 */
readonly class OcrScanResult
{
    public function __construct(
        public ?string $CodeType,
        public ScanData $ScanData,
        public ?\DateTimeImmutable $Timestamp,
        public ?Location $Location,
        public NodeId $ImageId,
        public int $Quality,
        public Position $Position,
        public ?string $Font,
        public ?\DateTimeImmutable $DecodingTime,
    ) {
    }
}
