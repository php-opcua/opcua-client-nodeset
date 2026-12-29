<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\ECM\Types;

use PhpOpcua\Nodeset\ECM\Enums;

/**
 * DTO for the MeasurementPeriodDataType structured data type.
 *
 * @generated
 */
readonly class MeasurementPeriodDataType
{
    public function __construct(
        public float $Duration,
        public Enums\MeasurementPeriodEnum|int $Definition,
    ) {
    }
}
