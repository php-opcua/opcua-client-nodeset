<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Nodeset\TMC\Enums;

/**
 * DTO for the MaterialListItemType structured data type.
 *
 * @generated
 */
readonly class MaterialListItemType
{
    public function __construct(
        public ?string $AssemblyID,
        public ?string $MaterialPointID,
        public ?string $MaterialPointMES_ID,
        public MaterialSublotType $MaterialSublot,
        public Enums\MaterialStockStatusEnumeration|int $MaterialStockStatus,
        public array $FollowUpMaterials,
    ) {
    }
}
