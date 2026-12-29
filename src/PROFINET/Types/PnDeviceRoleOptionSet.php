<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\PROFINET\Types;

/**
 * DTO for the PnDeviceRoleOptionSet structured data type.
 *
 * @generated
 */
readonly class PnDeviceRoleOptionSet
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
