<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Nodeset\BACnet\Enums;

/**
 * DTO for the BACnetWeekNDay structured data type.
 *
 * @generated
 */
readonly class BACnetWeekNDay
{
    public function __construct(
        public Enums\BACnetMonth|int $Month,
        public Enums\BACnetDay|int $Day,
        public Enums\BACnetDayOfWeek|int $DayOfWeek,
    ) {
    }
}
