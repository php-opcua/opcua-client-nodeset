<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSKeyValueDataType;

/**
 * Codec for the OPENSCSKeyValueDataType structured data type.
 *
 * @generated
 */
class OPENSCSKeyValueDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSKeyValueDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSKeyValueDataType
    {
        return new OPENSCSKeyValueDataType(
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
        $encoder->writeString($value->Key);
        $encoder->writeString($value->Value);
    }
}
