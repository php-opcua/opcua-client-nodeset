<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

/**
 * DTO for the BACnetEventParameter structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetEventParameter
{
    public function __construct(
        public ?BACnetEventParameterChangeOfBitstring $Change_of_bitstring = null,
        public ?BACnetEventParameterChangeOfState $Change_of_state = null,
        public ?BACnetEventParameterChangeOfValue $Change_of_value = null,
        public ?BACnetEventParameterCommandFailure $Command_failure = null,
        public ?BACnetEventParameterFloatingLimit $Floating_limit = null,
        public ?BACnetEventParameterOutOfRange $Out_of_range = null,
        public ?BACnetEventFaultParameterExtended $Extended = null,
        public ?BACnetEventParameterBufferReady $Buffer_ready = null,
        public ?BACnetEventParameterUnsignedRange $Unsigned_range = null,
        public ?BACnetEventParameterDoubleOutOfRange $Double_out_of_range = null,
        public ?BACnetEventParameterSignedOutOfRange $Signed_out_of_range = null,
        public ?BACnetEventParameterUnsignedOutOfRange $Unsigned_out_of_range = null,
        public ?BACnetEventParameterChangeOfCharacterString $Change_of_characterstring = null,
        public ?BACnetEventParameterChangeOfLifeSafety $Change_of_life_safety = null,
        public ?int $SwitchField = null,
    ) {
    }
}
