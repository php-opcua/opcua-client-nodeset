<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\FDI\Types;

use PhpOpcua\Client\Types\NodeId;
use PhpOpcua\Client\Types\QualifiedName;

/**
 * DTO for the RelativePathElement structured data type.
 *
 * @generated
 */
readonly class RelativePathElement
{
    public function __construct(
        public NodeId $ReferenceTypeId,
        public bool $IsInverse,
        public bool $IncludeSubtypes,
        public QualifiedName $TargetName,
    ) {
    }
}
