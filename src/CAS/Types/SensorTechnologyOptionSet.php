<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\CAS\Types;

/**
 * DTO for the SensorTechnologyOptionSet structured data type.
 *
 * @generated
 */
readonly class SensorTechnologyOptionSet
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
