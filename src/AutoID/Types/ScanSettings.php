<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

use PhpOpcua\Nodeset\AutoID\Enums;

/**
 * DTO for the ScanSettings structured data type.
 *
 * @generated
 */
readonly class ScanSettings
{
    public function __construct(
        public float $Duration,
        public int $Cycles,
        public bool $DataAvailable,
        public Enums\LocationTypeEnumeration|int|null $LocationType,
    ) {
    }
}
