<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the PartIdDataType structured data type.
 *
 * @generated
 */
readonly class PartIdDataType
{
    public function __construct(
        public ?string $Id,
        public ?LocalizedText $Description,
    ) {
    }
}
