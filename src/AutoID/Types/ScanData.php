<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the ScanData structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class ScanData
{
    public function __construct(
        public ?string $ByteString = null,
        public ?string $String = null,
        public ?ScanDataEpc $Epc = null,
        public ?Variant $Custom = null,
        public ?int $SwitchField = null,
    ) {
    }
}
