<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Types;

use PhpOpcua\Nodeset\MachineVision\Enums;

/**
 * DTO for the SystemStateDescriptionDataType structured data type.
 *
 * @generated
 */
readonly class SystemStateDescriptionDataType
{
    public function __construct(
        public Enums\SystemStateDataType|int $State,
        public ?string $StateDescription,
    ) {
    }
}
