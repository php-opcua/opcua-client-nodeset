<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Woodworking\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Client\Types\NodeId;

/**
 * DTO for the WwMessageArgumentDataType structured data type.
 *
 * @generated
 */
readonly class WwMessageArgumentDataType
{
    public function __construct(
        public ?string $Name,
        public NodeId $DataType,
        public int $ValueRank,
        public array $ArrayDimensions,
        public LocalizedText $Description,
        public WwMessageArgumentValueDataType $Value,
    ) {
    }
}
