<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Types;

/**
 * DTO for the CalendarEntryType structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class CalendarEntryType
{
    public function __construct(
        public ?DateType $Date = null,
        public ?DateRangeType $DateRange = null,
        public ?int $SwitchField = null,
    ) {
    }
}
