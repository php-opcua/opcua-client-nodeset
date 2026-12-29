<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the EUInformation structured data type.
 *
 * @generated
 */
readonly class EUInformation
{
    public function __construct(
        public ?string $NamespaceUri,
        public int $UnitId,
        public LocalizedText $DisplayName,
        public LocalizedText $Description,
    ) {
    }
}
