<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Types;

use PhpOpcua\Client\Types\NodeId;

/**
 * DTO for the OpticalScanResult structured data type.
 *
 * @generated
 */
readonly class OpticalScanResult
{
    public function __construct(
        public ?float $Grade,
        public mixed $Position,
        public ?string $Symbology,
        public ?NodeId $ImageId,
    ) {
    }
}
