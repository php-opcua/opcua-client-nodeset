<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\POWERLINK\Types;

/**
 * DTO for the PowerlinkAttribute structured data type.
 *
 * @generated
 */
readonly class PowerlinkAttribute
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
