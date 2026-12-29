<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Types;

use PhpOpcua\Nodeset\Scheduler\Enums;

/**
 * DTO for the DateType structured data type.
 *
 * @generated
 */
readonly class DateType
{
    public function __construct(
        public int $Year,
        public Enums\Month|int $Month,
        public Enums\DayOfMonth|int $DayOfMonth,
        public Enums\DayOfWeek|int $DayOfWeek,
    ) {
    }
}
