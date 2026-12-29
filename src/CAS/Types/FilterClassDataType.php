<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\CAS\Types;

use PhpOpcua\Nodeset\CAS\Enums;

/**
 * DTO for the FilterClassDataType structured data type.
 *
 * @generated
 */
readonly class FilterClassDataType
{
    public function __construct(
        public Enums\FilterClassEnum|int $A,
        public Enums\FilterClassEnum|int $B,
        public Enums\FilterClassEnum|int $C,
    ) {
    }
}
