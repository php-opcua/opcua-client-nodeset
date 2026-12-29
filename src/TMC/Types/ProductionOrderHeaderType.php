<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the ProductionOrderHeaderType structured data type.
 *
 * @generated
 */
readonly class ProductionOrderHeaderType
{
    public function __construct(
        public ?string $Number,
        public MaterialDefinitionType $ProducedMaterial,
        public float $TargetQuantity,
        public bool $ContinueAtJobEnd,
        public ?\DateTimeImmutable $TargetStartTime,
        public ?\DateTimeImmutable $TargetEndTime,
        public ?string $DataSetID,
        public LocalizedText $DataSetDescription,
        public ?string $MaterialListID,
        public LocalizedText $MaterialListDescription,
    ) {
    }
}
