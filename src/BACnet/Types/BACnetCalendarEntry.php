<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetCalendarEntry structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetCalendarEntry
{
    public function __construct(
        public ?BACnetDate $Date = null,
        public ?BACnetDateRange $DateRange = null,
        public ?BACnetWeekNDay $WeekNDay = null,
        public ?int $SwitchField = null,
    ) {
    }
}
