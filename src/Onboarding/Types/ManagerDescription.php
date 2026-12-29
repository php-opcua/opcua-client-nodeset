<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Onboarding\Types;

use PhpOpcua\Client\Types\LocalizedText;

/**
 * DTO for the ManagerDescription structured data type.
 *
 * @generated
 */
readonly class ManagerDescription
{
    public function __construct(
        public LocalizedText $Name,
        public bool $IsRequired,
        public ?string $PurposeUri,
        public ?string $ProtocolUri,
        public array $EndpointUrls,
    ) {
    }
}
