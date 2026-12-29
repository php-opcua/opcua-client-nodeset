<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the RootCauseMessageType structured data type.
 *
 * @generated
 */
readonly class RootCauseMessageType
{
    public function __construct(
        public ?string $ID,
        public LocalizedText $LocalText,
        public ?string $GroupID,
    ) {
    }
}
