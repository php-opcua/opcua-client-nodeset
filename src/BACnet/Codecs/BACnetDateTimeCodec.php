<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Types\BACnetDateTime;

/**
 * Codec for the BACnetDateTime structured data type.
 *
 * @generated
 */
class BACnetDateTimeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetDateTime
     */
    public function decode(BinaryDecoder $decoder): BACnetDateTime
    {
        return new BACnetDateTime(
            (new BACnetDateCodec())->decode($decoder),
            (new BACnetTimeCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new BACnetDateCodec())->encode($encoder, $value->Date);
        (new BACnetTimeCodec())->encode($encoder, $value->Time);
    }
}
