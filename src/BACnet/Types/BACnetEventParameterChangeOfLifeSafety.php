<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Nodeset\BACnet\Enums;

/**
 * DTO for the BACnetEventParameterChangeOfLifeSafety structured data type.
 *
 * @generated
 */
readonly class BACnetEventParameterChangeOfLifeSafety
{
    public function __construct(
        public Enums\BACnetLifeSafetyState|int $NewState,
        public Enums\BACnetLifeSafetyMode|int $NewMode,
        public Enums\BACnetLifeSafetyOperation|int $OperationExtended,
    ) {
    }
}
