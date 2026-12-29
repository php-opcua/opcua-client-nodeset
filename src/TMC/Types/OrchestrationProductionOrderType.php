<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

/**
 * DTO for the OrchestrationProductionOrderType structured data type.
 *
 * @generated
 */
readonly class OrchestrationProductionOrderType
{
    public function __construct(
        public ProductionOrderHeaderType $Header,
        public MaterialListType $MaterialList,
        public DataSetType $DataSet,
        public array $ActiveMachineModules,
    ) {
    }
}
