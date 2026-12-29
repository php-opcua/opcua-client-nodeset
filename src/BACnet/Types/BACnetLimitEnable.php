<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetLimitEnable structured data type.
 *
 * @generated
 */
readonly class BACnetLimitEnable
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
