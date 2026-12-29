<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Types;

/**
 * DTO for the ExplosionZoneOptionSet structured data type.
 *
 * @generated
 */
readonly class ExplosionZoneOptionSet
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
