<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

/**
 * DTO for the OPENSCSLabelPropertyDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSLabelPropertyDataType
{
    public function __construct(
        public ?string $PropertyID,
        public ?string $PropertyDescription,
        public ?string $PropertyValue,
    ) {
    }
}
