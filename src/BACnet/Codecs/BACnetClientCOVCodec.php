<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetClientCOV;

/**
 * Codec for the BACnetClientCOV structured data type.
 *
 * @generated
 */
class BACnetClientCOVCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetClientCOV
     */
    public function decode(BinaryDecoder $decoder): BACnetClientCOV
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetClientCOV(SwitchField: 0),
            1 => new BACnetClientCOV(Real_increment: $decoder->readFloat(), SwitchField: 1),
            default => throw new EncodingException("BACnetClientCOV: unknown union field {$switchField}."),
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
            $value->Real_increment !== null => 1,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeFloat($value->Real_increment),
            default => throw new EncodingException("BACnetClientCOV: unknown union field {$switchField}."),
        };
    }
}
