<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Nodeset\TMC\Enums;

/**
 * DTO for the MaterialStorageBufferDataType structured data type.
 *
 * @generated
 */
readonly class MaterialStorageBufferDataType
{
    public function __construct(
        public ?string $ID,
        public MaterialDefinitionType $StoredMaterial,
        public EUInformation $EngineeringUnits,
        public float $TotalStorageCapacity,
        public Enums\StorageLogicEnumeration|int $StorageLogic,
        public Enums\StorageMixingLogicEnumeration|int $MixingLogic,
    ) {
    }
}
