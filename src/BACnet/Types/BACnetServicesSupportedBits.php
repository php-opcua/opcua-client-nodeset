<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetServicesSupportedBits structured data type.
 *
 * @generated
 */
readonly class BACnetServicesSupportedBits
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
