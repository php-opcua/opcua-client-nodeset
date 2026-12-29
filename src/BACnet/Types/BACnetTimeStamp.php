<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetTimeStamp structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetTimeStamp
{
    public function __construct(
        public ?BACnetTime $Time = null,
        public ?int $SequenceNumber = null,
        public ?BACnetDateTime $DateTime = null,
        public ?int $SwitchField = null,
    ) {
    }
}
