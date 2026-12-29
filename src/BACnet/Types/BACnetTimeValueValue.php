<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Client\Types\ExtensionObject;
use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the BACnetTimeValueValue structured data type.
 *
 * @generated
 */
readonly class BACnetTimeValueValue
{
    public function __construct(
        public bool $BooleanValue,
        public Variant $UnsignedValue,
        public Variant $SignedValue,
        public ?string $OctedStringValue,
        public ?string $CharStringValue,
        public int $ObjectIdentifierValue,
        public int $EnumerationValue,
        public ExtensionObject $BitStringValue,
    ) {
    }
}
