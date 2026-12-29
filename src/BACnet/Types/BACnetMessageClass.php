<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the BACnetMessageClass structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetMessageClass
{
    public function __construct(
        public ?Variant $Unsigned = null,
        public ?string $String = null,
        public ?int $SwitchField = null,
    ) {
    }
}
