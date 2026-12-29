<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetObjectTypeSupportedBits structured data type.
 *
 * @generated
 */
readonly class BACnetObjectTypeSupportedBits
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
