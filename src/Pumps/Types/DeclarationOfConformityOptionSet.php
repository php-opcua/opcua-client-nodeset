<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Types;

/**
 * DTO for the DeclarationOfConformityOptionSet structured data type.
 *
 * @generated
 */
readonly class DeclarationOfConformityOptionSet
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
