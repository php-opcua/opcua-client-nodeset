<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

/**
 * DTO for the Location structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class Location
{
    public function __construct(
        public ?string $NMEA = null,
        public ?LocalCoordinate $Local = null,
        public ?WGS84Coordinate $WGS84 = null,
        public ?string $Name = null,
        public ?int $SwitchField = null,
    ) {
    }
}
