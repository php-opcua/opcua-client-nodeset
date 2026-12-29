<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetEventTransitionBits structured data type.
 *
 * @generated
 */
readonly class BACnetEventTransitionBits
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
