<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\ISA95\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Client\Types\NodeId;
use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the ISA95TestResultMeasurementDataType structured data type.
 *
 * @generated
 */
readonly class ISA95TestResultMeasurementDataType
{
    public function __construct(
        public NodeId $Id,
        public LocalizedText $TestResultDescription,
        public ?\DateTimeImmutable $Date,
        public Variant $Result,
        public EUInformation $ResultUnitOfMeasure,
        public ?\DateTimeImmutable $Expiration,
    ) {
    }
}
