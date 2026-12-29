<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Onboarding\Types;

/**
 * DTO for the CompositeIdentityTicketType structured data type.
 *
 * @generated
 */
readonly class CompositeIdentityTicketType
{
    public function __construct(
        public ?string $ManufacturerName,
        public ?string $ModelName,
        public ?string $ModelVersion,
        public ?string $HardwareRevision,
        public ?string $SoftwareRevision,
        public ?string $SerialNumber,
        public ?\DateTimeImmutable $ManufactureDate,
        public array $Authorities,
        public ?string $CompositeInstanceUri,
        public array $Devices,
        public array $Composites,
    ) {
    }
}
