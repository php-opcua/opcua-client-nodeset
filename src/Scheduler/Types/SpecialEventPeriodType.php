<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Types;

use PhpOpcua\Client\Types\NodeId;

/**
 * DTO for the SpecialEventPeriodType structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class SpecialEventPeriodType
{
    public function __construct(
        public ?CalendarEntryType $CalendarEntry = null,
        public ?NodeId $CalendarReference = null,
        public ?int $SwitchField = null,
    ) {
    }
}
