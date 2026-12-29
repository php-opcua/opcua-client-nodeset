<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Types;

/**
 * DTO for the OPENSCSAggregationDataType structured data type.
 *
 * @generated
 */
readonly class OPENSCSAggregationDataType
{
    public function __construct(
        public OPENSCSLabelDataType $ParentElement,
        public OPENSCSLabelCollectionDataType $ParentElementCollection,
    ) {
    }
}
