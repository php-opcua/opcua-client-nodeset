<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetEventParameterExtendedParameters;

/**
 * Codec for the BACnetEventParameterExtendedParameters structured data type.
 *
 * @generated
 */
class BACnetEventParameterExtendedParametersCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetEventParameterExtendedParameters
     */
    public function decode(BinaryDecoder $decoder): BACnetEventParameterExtendedParameters
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetEventParameterExtendedParameters(SwitchField: 0),
            1 => new BACnetEventParameterExtendedParameters(Real: $decoder->readDouble(), SwitchField: 1),
            2 => new BACnetEventParameterExtendedParameters(Unsigned: $decoder->readUInt32(), SwitchField: 2),
            3 => new BACnetEventParameterExtendedParameters(Boolean: $decoder->readBoolean(), SwitchField: 3),
            4 => new BACnetEventParameterExtendedParameters(Double: $decoder->readDouble(), SwitchField: 4),
            5 => new BACnetEventParameterExtendedParameters(Octed: $this->readArray($decoder, fn () => $decoder->readByte()), SwitchField: 5),
            6 => new BACnetEventParameterExtendedParameters(CharacterString: $decoder->readString(), SwitchField: 6),
            7 => new BACnetEventParameterExtendedParameters(BitString: $decoder->readExtensionObject(), SwitchField: 7),
            8 => new BACnetEventParameterExtendedParameters(Enum: $decoder->readUInt32(), SwitchField: 8),
            9 => new BACnetEventParameterExtendedParameters(Date: (new BACnetDateCodec())->decode($decoder), SwitchField: 9),
            10 => new BACnetEventParameterExtendedParameters(Time: (new BACnetTimeCodec())->decode($decoder), SwitchField: 10),
            11 => new BACnetEventParameterExtendedParameters(ObjectIdentifier: $decoder->readUInt32(), SwitchField: 11),
            12 => new BACnetEventParameterExtendedParameters(Reference: (new BACnetDeviceObjectPropertyReferenceCodec())->decode($decoder), SwitchField: 12),
            13 => new BACnetEventParameterExtendedParameters(Integer: $decoder->readInt32(), SwitchField: 13),
            default => throw new EncodingException("BACnetEventParameterExtendedParameters: unknown union field {$switchField}."),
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
            $value->Unsigned !== null => 2,
            $value->Boolean !== null => 3,
            $value->Double !== null => 4,
            $value->Octed !== null => 5,
            $value->CharacterString !== null => 6,
            $value->BitString !== null => 7,
            $value->Enum !== null => 8,
            $value->Date !== null => 9,
            $value->Time !== null => 10,
            $value->ObjectIdentifier !== null => 11,
            $value->Reference !== null => 12,
            $value->Integer !== null => 13,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeDouble($value->Real),
            2 => $encoder->writeUInt32($value->Unsigned),
            3 => $encoder->writeBoolean($value->Boolean),
            4 => $encoder->writeDouble($value->Double),
            5 => $this->writeArray($encoder, $value->Octed, fn ($item) => $encoder->writeByte($item)),
            6 => $encoder->writeString($value->CharacterString),
            7 => $encoder->writeExtensionObject($value->BitString),
            8 => $encoder->writeUInt32($value->Enum),
            9 => (new BACnetDateCodec())->encode($encoder, $value->Date),
            10 => (new BACnetTimeCodec())->encode($encoder, $value->Time),
            11 => $encoder->writeUInt32($value->ObjectIdentifier),
            12 => (new BACnetDeviceObjectPropertyReferenceCodec())->encode($encoder, $value->Reference),
            13 => $encoder->writeInt32($value->Integer),
            default => throw new EncodingException("BACnetEventParameterExtendedParameters: unknown union field {$switchField}."),
        };
    }

    private function readArray(BinaryDecoder $decoder, callable $readItem): array
    {
        $count = $decoder->readInt32();
        if ($count > $decoder->getRemainingLength()) {
            throw new EncodingException("Array of {$count} elements is longer than the data.");
        }

        $items = [];
        for ($i = 0; $i < $count; $i++) {
            $items[] = $readItem();
        }

        return $items;
    }

    private function writeArray(BinaryEncoder $encoder, array $items, callable $writeItem): void
    {
        $encoder->writeInt32(count($items));
        foreach ($items as $item) {
            $writeItem($item);
        }
    }
}
