<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

/**
 * DTO for the OPENSCSKeyValueDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSKeyValueDataType
{
    public function __construct(
        public ?string $Key,
        public ?string $Value,
    ) {
    }
}
