<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Nodeset\TMC\Enums;

/**
 * DTO for the DataDefinitionType structured data type.
 *
 * @generated
 */
readonly class DataDefinitionType
{
    public function __construct(
        public ?string $ID,
        public ?string $MES_ID,
        public LocalizedText $Description,
        public EUInformation $EngineeringUnits,
        public ?string $DisplayFormat,
        public Enums\ParameterDependencyEnumeration|int $Dependency,
        public ?string $DataType,
        public bool $UserSubset,
        public Range $ControlRange,
        public Range $AlarmRange,
    ) {
    }
}
