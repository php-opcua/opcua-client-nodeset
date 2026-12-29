<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\POWERLINK\Types;

/**
 * DTO for the ErrorRegisterBits structured data type.
 *
 * @generated
 */
readonly class ErrorRegisterBits
{
    public function __construct(
        public ?string $Value,
        public ?string $ValidBits,
    ) {
    }
}
