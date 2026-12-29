<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Types;

/**
 * DTO for the GroundControlPointDataType structured data type.
 *
 * @generated
 */
readonly class GroundControlPointDataType
{
    public function __construct(
        public _3DGeographicCoordinateDataType $GlobalPosition,
        public _3DCartesianCoordinates $LocalPosition,
    ) {
    }
}
