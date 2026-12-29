<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Nodeset\BACnet\Enums;

/**
 * DTO for the BACnetPropertyStates structured data type.
 *
 * @generated
 */
readonly class BACnetPropertyStates
{
    public function __construct(
        public bool $BooleanValue,
        public Enums\BACnetBinaryPV|int $BinaryValue,
        public Enums\BACnetEventEnumType|int $EventType,
        public Enums\BACnetPolarity|int $Polarity,
        public Enums\BACnetProgramRequest|int $ProgramChange,
        public Enums\BACnetProgramStates|int $ProgramState,
        public Enums\BACnetProgramError|int $ProgramError,
        public Enums\BACnetReliability|int $Reliability,
        public Enums\BACnetEventState|int $State,
        public Enums\BACnetDeviceStatus|int $SystemStatus,
        public EUInformation $Units,
        public int $UnsignedValue,
        public Enums\BACnetLifeSafetyMode|int $LifeSafetyMode,
        public Enums\BACnetLifeSafetyState|int $LifeSafetyState,
    ) {
    }
}
