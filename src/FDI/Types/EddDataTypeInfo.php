<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\FDI\Types;

use PhpOpcua\Nodeset\FDI\Enums;

/**
 * DTO for the EddDataTypeInfo structured data type.
 *
 * @generated
 */
readonly class EddDataTypeInfo
{
    public function __construct(
        public Enums\EddDataTypeEnum|int $EddDataType,
        public int $Size,
    ) {
    }
}
