<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Types;

use PhpOpcua\Client\Types\NodeId;
use PhpOpcua\Client\Types\Variant;

/**
 * DTO for the WriteLocalVariableActionType structured data type.
 *
 * @generated
 */
readonly class WriteLocalVariableActionType
{
    public function __construct(
        public int $LastActionResult,
        public NodeId $Variable,
        public Variant $Value,
    ) {
    }
}
