<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetPriorityValue;

/**
 * Codec for the BACnetPriorityValue structured data type.
 *
 * @generated
 */
class BACnetPriorityValueCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetPriorityValue
     */
    public function decode(BinaryDecoder $decoder): BACnetPriorityValue
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetPriorityValue(SwitchField: 0),
            1 => new BACnetPriorityValue(Real: $decoder->readFloat(), SwitchField: 1),
            2 => new BACnetPriorityValue(Enumerated: $decoder->readInt32(), SwitchField: 2),
            3 => new BACnetPriorityValue(Unsigned: $decoder->readVariant(), SwitchField: 3),
            4 => new BACnetPriorityValue(Boolean: $decoder->readBoolean(), SwitchField: 4),
            5 => new BACnetPriorityValue(Signed: $decoder->readVariant(), SwitchField: 5),
            6 => new BACnetPriorityValue(Double: $decoder->readDouble(), SwitchField: 6),
            default => throw new EncodingException("BACnetPriorityValue: unknown union field {$switchField}."),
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
            $value->Real !== null => 1,
            $value->Enumerated !== null => 2,
            $value->Unsigned !== null => 3,
            $value->Boolean !== null => 4,
            $value->Signed !== null => 5,
            $value->Double !== null => 6,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeFloat($value->Real),
            2 => $encoder->writeInt32($value->Enumerated),
            3 => $encoder->writeVariant($value->Unsigned),
            4 => $encoder->writeBoolean($value->Boolean),
            5 => $encoder->writeVariant($value->Signed),
            6 => $encoder->writeDouble($value->Double),
            default => throw new EncodingException("BACnetPriorityValue: unknown union field {$switchField}."),
        };
    }
}
