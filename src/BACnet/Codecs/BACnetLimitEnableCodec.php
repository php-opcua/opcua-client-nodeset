<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Types\BACnetLimitEnable;

/**
 * Codec for the BACnetLimitEnable structured data type.
 *
 * @generated
 */
class BACnetLimitEnableCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetLimitEnable
     */
    public function decode(BinaryDecoder $decoder): BACnetLimitEnable
    {
        return new BACnetLimitEnable(
            $decoder->readByteString(),
            $decoder->readByteString(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeByteString($value->Value);
        $encoder->writeByteString($value->ValidBits);
    }
}
