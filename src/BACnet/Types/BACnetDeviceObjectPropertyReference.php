<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Nodeset\BACnet\Enums;

/**
 * DTO for the BACnetDeviceObjectPropertyReference structured data type.
 *
 * @generated
 */
readonly class BACnetDeviceObjectPropertyReference
{
    public function __construct(
        public int $ObjectIdentifier,
        public Enums\BACnetPropertyIdentifier|int|null $PropertyIdentifier,
        public ?int $PropertyArrayIndex,
        public ?int $DeviceIdentifier,
    ) {
    }
}
