<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Types;

/**
 * DTO for the _3DCartesianCoordinates structured data type.
 *
 * @generated
 */
readonly class _3DCartesianCoordinates
{
    public function __construct(
        public float $X,
        public float $Y,
        public float $Z,
    ) {
    }
}
