<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\PADIM\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Nodeset\PADIM\Enums;

/**
 * DTO for the ChemicalSubstanceDataType structured data type.
 *
 * @generated
 */
readonly class ChemicalSubstanceDataType
{
    public function __construct(
        public Enums\PatDictionaryEnum|int $PatDictionary,
        public LocalizedText $Label,
        public LocalizedText $Id,
    ) {
    }
}
