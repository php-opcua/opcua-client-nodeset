<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the RecipeIdInternalDataType structured data type.
 *
 * @generated
 */
readonly class RecipeIdInternalDataType
{
    public function __construct(
        public ?string $Id,
        public ?string $Version,
        public ?string $Hash,
        public ?string $HashAlgorithm,
        public ?LocalizedText $Description,
    ) {
    }
}
