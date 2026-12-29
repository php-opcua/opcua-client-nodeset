<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Types\BACnetEventTransitionBits;

/**
 * Codec for the BACnetEventTransitionBits structured data type.
 *
 * @generated
 */
class BACnetEventTransitionBitsCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetEventTransitionBits
     */
    public function decode(BinaryDecoder $decoder): BACnetEventTransitionBits
    {
        return new BACnetEventTransitionBits(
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
