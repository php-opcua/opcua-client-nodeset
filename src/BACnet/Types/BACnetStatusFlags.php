<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetStatusFlags structured data type.
 *
 * @generated
 */
readonly class BACnetStatusFlags
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
