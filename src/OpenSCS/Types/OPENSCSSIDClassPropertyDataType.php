<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

/**
 * DTO for the OPENSCSSIDClassPropertyDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSSIDClassPropertyDataType
{
    public function __construct(
        public ?string $PropertyID,
        public ?string $PropertyDescription,
        public ?string $PropertyValue,
        public array $LabelProperty,
    ) {
    }
}
