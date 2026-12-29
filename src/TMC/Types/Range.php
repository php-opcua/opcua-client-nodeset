<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

/**
 * DTO for the Range structured data type.
 *
 * @generated
 */
readonly class Range
{
    public function __construct(
        public float $Low,
        public float $High,
    ) {
    }
}
