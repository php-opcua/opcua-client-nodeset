<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Nodeset\TMC\Enums;

/**
 * DTO for the MaterialLotType structured data type.
 *
 * @generated
 */
readonly class MaterialLotType
{
    public function __construct(
        public ?string $ID,
        public ?string $MES_ID,
        public LocalizedText $Description,
        public MaterialDefinitionType $MaterialDefinition,
        public Enums\MaterialStockStatusEnumeration|int $Status,
        public ?\DateTimeImmutable $ProductionDate,
        public ?\DateTimeImmutable $BestUsedBeforeDate,
        public ?array $Properties,
    ) {
    }
}
