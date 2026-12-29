<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetTimeStamp;

/**
 * Codec for the BACnetTimeStamp structured data type.
 *
 * @generated
 */
class BACnetTimeStampCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetTimeStamp
     */
    public function decode(BinaryDecoder $decoder): BACnetTimeStamp
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetTimeStamp(SwitchField: 0),
            1 => new BACnetTimeStamp(Time: (new BACnetTimeCodec())->decode($decoder), SwitchField: 1),
            2 => new BACnetTimeStamp(SequenceNumber: $decoder->readUInt16(), SwitchField: 2),
            3 => new BACnetTimeStamp(DateTime: (new BACnetDateTimeCodec())->decode($decoder), SwitchField: 3),
            default => throw new EncodingException("BACnetTimeStamp: unknown union field {$switchField}."),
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
            $value->Time !== null => 1,
            $value->SequenceNumber !== null => 2,
            $value->DateTime !== null => 3,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => (new BACnetTimeCodec())->encode($encoder, $value->Time),
            2 => $encoder->writeUInt16($value->SequenceNumber),
            3 => (new BACnetDateTimeCodec())->encode($encoder, $value->DateTime),
            default => throw new EncodingException("BACnetTimeStamp: unknown union field {$switchField}."),
        };
    }
}
