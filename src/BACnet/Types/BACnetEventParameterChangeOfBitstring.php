<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Client\Types\ExtensionObject;

/**
 * DTO for the BACnetEventParameterChangeOfBitstring structured data type.
 *
 * @generated
 */
readonly class BACnetEventParameterChangeOfBitstring
{
    public function __construct(
        public int $Time_delay,
        public ExtensionObject $Bitmask,
        public array $List_of_bitstring_values,
    ) {
    }
}
