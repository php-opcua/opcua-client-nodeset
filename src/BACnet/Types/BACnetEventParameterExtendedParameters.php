<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Types;

use PhpOpcua\Client\Types\ExtensionObject;

/**
 * DTO for the BACnetEventParameterExtendedParameters structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class BACnetEventParameterExtendedParameters
{
    public function __construct(
        public ?float $Real = null,
        public ?int $Unsigned = null,
        public ?bool $Boolean = null,
        public ?float $Double = null,
        public ?array $Octed = null,
        public ?string $CharacterString = null,
        public ?ExtensionObject $BitString = null,
        public ?int $Enum = null,
        public ?BACnetDate $Date = null,
        public ?BACnetTime $Time = null,
        public ?int $ObjectIdentifier = null,
        public ?BACnetDeviceObjectPropertyReference $Reference = null,
        public ?int $Integer = null,
        public ?int $SwitchField = null,
    ) {
    }
}
