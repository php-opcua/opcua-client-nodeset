<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

/**
 * DTO for the OPENSCSLabelDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSLabelDataType
{
    public function __construct(
        public ?string $ID,
        public array $LabelProperties,
    ) {
    }
}
