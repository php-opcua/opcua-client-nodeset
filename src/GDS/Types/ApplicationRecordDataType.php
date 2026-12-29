<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GDS\Types;

use PhpOpcua\Client\Types\NodeId;
use PhpOpcua\Nodeset\GDS\Enums;

/**
 * DTO for the ApplicationRecordDataType structured data type.
 *
 * @generated
 */
readonly class ApplicationRecordDataType
{
    public function __construct(
        public NodeId $ApplicationId,
        public ?string $ApplicationUri,
        public Enums\ApplicationType|int $ApplicationType,
        public array $ApplicationNames,
        public ?string $ProductUri,
        public array $DiscoveryUrls,
        public array $ServerCapabilities,
    ) {
    }
}
