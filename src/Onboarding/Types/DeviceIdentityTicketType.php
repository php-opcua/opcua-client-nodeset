<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Onboarding\Types;

/**
 * DTO for the DeviceIdentityTicketType structured data type.
 *
 * @generated
 */
readonly class DeviceIdentityTicketType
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
        public ?string $ProductInstanceUri,
    ) {
    }
}
