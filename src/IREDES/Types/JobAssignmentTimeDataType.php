<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\IREDES\Types;

/**
 * DTO for the JobAssignmentTimeDataType structured data type.
 *
 * Union: at most one field is set. SwitchField is its position, starting at 1, or 0 for none;
 * leave it null to have it worked out from the field that is set.
 *
 * @generated
 */
readonly class JobAssignmentTimeDataType
{
    public function __construct(
        public ?\DateTimeImmutable $ExpectedFinishTime = null,
        public ?float $ExpectedDuration = null,
        public ?int $SwitchField = null,
    ) {
    }
}
