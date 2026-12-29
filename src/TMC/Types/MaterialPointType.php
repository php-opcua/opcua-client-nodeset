<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Client\Types\NodeId;

/**
 * DTO for the MaterialPointType structured data type.
 *
 * @generated
 */
readonly class MaterialPointType
{
    public function __construct(
        public ?string $ID,
        public LocalizedText $Description,
        public array $MaterialCapability,
        public NodeId $ConnectedMaterialPoint,
        public bool $PropagatesProductionOrder,
    ) {
    }
}
