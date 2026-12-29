<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\FDT\Types;

use PhpOpcua\Nodeset\FDT\Enums;

/**
 * DTO for the FdtDeviceClassificationType structured data type.
 *
 * @generated
 */
readonly class FdtDeviceClassificationType
{
    public function __construct(
        public Enums\ClassificationDomainId|int $ClassificationDomain,
        public Enums\ClassificationId|int $DeviceClassification,
    ) {
    }
}
