<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetFaultParameter structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetFaultParameter
{
    public function __construct(
        public ?BACnetFaultParameterFaultCharacterstring $Fault_characterstring = null,
        public ?BACnetFaultParameterFaultLifeSafety $Fault_life_safety = null,
        public ?BACnetFaultParameterFaultState $Fault_state = null,
        public ?BACnetFaultParameterFaultStatusFlags $Fault_status_flags = null,
        public ?BACnetEventFaultParameterExtended $Fault_extended = null,
        public ?int $SwitchField = null,
    ) {
    }
}
