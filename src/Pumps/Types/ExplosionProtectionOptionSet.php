<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Types;

/**
 * DTO for the ExplosionProtectionOptionSet structured data type.
 *
 * @generated
 */
readonly class ExplosionProtectionOptionSet
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
