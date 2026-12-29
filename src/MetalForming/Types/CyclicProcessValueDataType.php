<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MetalForming\Types;

use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the CyclicProcessValueDataType structured data type.
 *
 * @generated
 */
readonly class CyclicProcessValueDataType
{
    public function __construct(
        public Variant $AnalogSignal,
        public Variant $Setpoint,
        public int $CycleCount,
        public bool $IsActive,
    ) {
    }
}
