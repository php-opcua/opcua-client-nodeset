<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Nodeset\BACnet\Enums;

/**
 * DTO for the BACnetDate structured data type.
 *
 * @generated
 */
readonly class BACnetDate
{
    public function __construct(
        public int $Year,
        public Enums\BACnetMonth|int $Month,
        public Enums\BACnetDayOfMonth|int $DayOfMonth,
        public Enums\BACnetDayOfWeek|int $DayOfWeek,
    ) {
    }
}
