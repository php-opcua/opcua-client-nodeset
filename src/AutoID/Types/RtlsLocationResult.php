<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

/**
 * DTO for the RtlsLocationResult structured data type.
 *
 * @generated
 */
readonly class RtlsLocationResult
{
    public function __construct(
        public ?string $CodeType,
        public ScanData $ScanData,
        public ?\DateTimeImmutable $Timestamp,
        public ?Location $Location,
        public float $Speed,
        public float $Heading,
        public Rotation $Rotation,
        public ?\DateTimeImmutable $ReceiveTime,
    ) {
    }
}
