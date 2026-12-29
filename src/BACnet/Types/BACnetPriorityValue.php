<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the BACnetPriorityValue structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetPriorityValue
{
    public function __construct(
        public ?float $Real = null,
        public ?int $Enumerated = null,
        public ?Variant $Unsigned = null,
        public ?bool $Boolean = null,
        public ?Variant $Signed = null,
        public ?float $Double = null,
        public ?int $SwitchField = null,
    ) {
    }
}
