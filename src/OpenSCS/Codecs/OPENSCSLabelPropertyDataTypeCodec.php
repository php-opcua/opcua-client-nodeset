<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSLabelPropertyDataType;

/**
 * Codec for the OPENSCSLabelPropertyDataType structured data type.
 *
 * @generated
 */
class OPENSCSLabelPropertyDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSLabelPropertyDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSLabelPropertyDataType
    {
        return new OPENSCSLabelPropertyDataType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeString($value->PropertyID);
        $encoder->writeString($value->PropertyDescription);
        $encoder->writeString($value->PropertyValue);
    }
}
