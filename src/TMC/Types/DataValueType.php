<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the DataValueType structured data type.
 *
 * @generated
 */
readonly class DataValueType
{
    public function __construct(
        public ?string $ID,
        public ?string $MES_ID,
        public LocalizedText $Description,
        public Variant $Value,
        public EUInformation $EngineeringUnits,
    ) {
    }
}
