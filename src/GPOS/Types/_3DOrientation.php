<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Types;

/**
 * DTO for the _3DOrientation structured data type.
 *
 * @generated
 */
readonly class _3DOrientation
{
    public function __construct(
        public float $A,
        public float $B,
        public float $C,
    ) {
    }
}
