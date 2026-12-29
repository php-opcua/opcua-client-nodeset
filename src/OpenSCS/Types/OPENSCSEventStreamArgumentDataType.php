<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

/**
 * DTO for the OPENSCSEventStreamArgumentDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSEventStreamArgumentDataType
{
    public function __construct(
        public ?string $SNFormat,
        public ?string $ParentSNFormat,
        public ?string $PackedElementSNFormat,
        public array $EventContext,
    ) {
    }
}
