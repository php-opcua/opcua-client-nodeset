<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetMessageClass;

/**
 * Codec for the BACnetMessageClass structured data type.
 *
 * @generated
 */
class BACnetMessageClassCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetMessageClass
     */
    public function decode(BinaryDecoder $decoder): BACnetMessageClass
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetMessageClass(SwitchField: 0),
            1 => new BACnetMessageClass(Unsigned: $decoder->readVariant(), SwitchField: 1),
            2 => new BACnetMessageClass(String: $decoder->readString(), SwitchField: 2),
            default => throw new EncodingException("BACnetMessageClass: unknown union field {$switchField}."),
        };
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $switchField = $value->SwitchField ?? match (true) {
            $value->Unsigned !== null => 1,
            $value->String !== null => 2,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeVariant($value->Unsigned),
            2 => $encoder->writeString($value->String),
            default => throw new EncodingException("BACnetMessageClass: unknown union field {$switchField}."),
        };
    }
}
