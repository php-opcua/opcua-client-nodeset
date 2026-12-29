<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetRecipient structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetRecipient
{
    public function __construct(
        public ?int $Device = null,
        public ?BACnetAddress $Address = null,
        public ?int $SwitchField = null,
    ) {
    }
}
