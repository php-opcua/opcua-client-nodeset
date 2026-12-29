<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

use PhpOpcua\Nodeset\OpenSCS\Enums;

/**
 * DTO for the OPENSCSLabelCollectionDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSLabelCollectionDataType
{
    public function __construct(
        public ?string $ID,
        public ?string $Description,
        public Enums\OPENSCSSerialNumberStateEnum|int $State,
        public ?string $AssociatedPoolID,
        public array $SerialNumbers,
        public array $LabelCollection,
        public ?array $LabelCollectionProperties,
    ) {
    }
}
