<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Types;

/**
 * DTO for the OfferedFieldbusesOptionSet structured data type.
 *
 * @generated
 */
readonly class OfferedFieldbusesOptionSet
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
