<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSAggregationDataType;

/**
 * Codec for the OPENSCSAggregationDataType structured data type.
 *
 * @generated
 */
class OPENSCSAggregationDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSAggregationDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSAggregationDataType
    {
        return new OPENSCSAggregationDataType(
            (new OPENSCSLabelDataTypeCodec())->decode($decoder),
            (new OPENSCSLabelCollectionDataTypeCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new OPENSCSLabelDataTypeCodec())->encode($encoder, $value->ParentElement);
        (new OPENSCSLabelCollectionDataTypeCodec())->encode($encoder, $value->ParentElementCollection);
    }
}
