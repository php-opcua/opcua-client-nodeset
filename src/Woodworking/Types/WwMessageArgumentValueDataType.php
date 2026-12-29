<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Woodworking\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the WwMessageArgumentValueDataType structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class WwMessageArgumentValueDataType
{
    public function __construct(
        public ?array $Array = null,
        public ?bool $Boolean = null,
        public ?int $Int16 = null,
        public ?int $Int32 = null,
        public ?int $Int64 = null,
        public ?int $SByte = null,
        public ?int $UInt16 = null,
        public ?int $UInt32 = null,
        public ?int $UInt64 = null,
        public ?int $Byte = null,
        public ?\DateTimeImmutable $DateTime = null,
        public ?string $Guid = null,
        public ?LocalizedText $LocalizedText = null,
        public ?float $Double = null,
        public ?float $Float = null,
        public ?string $String = null,
        public ?string $Other = null,
        public ?int $SwitchField = null,
    ) {
    }
}
