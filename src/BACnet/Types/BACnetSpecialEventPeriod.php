<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetSpecialEventPeriod structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetSpecialEventPeriod
{
    public function __construct(
        public ?BACnetCalendarEntry $CalendarEntry = null,
        public ?int $CalendarReference = null,
        public ?int $SwitchField = null,
    ) {
    }
}
