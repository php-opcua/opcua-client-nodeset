<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Woodworking\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Woodworking\Types\WwMessageArgumentValueDataType;

/**
 * Codec for the WwMessageArgumentValueDataType structured data type.
 *
 * @generated
 */
class WwMessageArgumentValueDataTypeCodec implements ExtensionObjectCodec
{
    private const MAX_NESTING_DEPTH = 64;

    private static int $depth = 0;

    /**
     * @param BinaryDecoder $decoder
     * @return WwMessageArgumentValueDataType
     */
    public function decode(BinaryDecoder $decoder): WwMessageArgumentValueDataType
    {
        if (++self::$depth > self::MAX_NESTING_DEPTH) {
            self::$depth--;

            throw new EncodingException('Structure nested more than ' . self::MAX_NESTING_DEPTH . ' levels.');
        }

        try {
            return $this->decodeFields($decoder);
        } finally {
            self::$depth--;
        }
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $switchField = $value->SwitchField ?? match (true) {
            $value->Array !== null => 1,
            $value->Boolean !== null => 2,
            $value->Int16 !== null => 3,
            $value->Int32 !== null => 4,
            $value->Int64 !== null => 5,
            $value->SByte !== null => 6,
            $value->UInt16 !== null => 7,
            $value->UInt32 !== null => 8,
            $value->UInt64 !== null => 9,
            $value->Byte !== null => 10,
            $value->DateTime !== null => 11,
            $value->Guid !== null => 12,
            $value->LocalizedText !== null => 13,
            $value->Double !== null => 14,
            $value->Float !== null => 15,
            $value->String !== null => 16,
            $value->Other !== null => 17,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $this->writeArray($encoder, $value->Array, fn ($item) => (new WwMessageArgumentValueDataTypeCodec())->encode($encoder, $item)),
            2 => $encoder->writeBoolean($value->Boolean),
            3 => $encoder->writeInt16($value->Int16),
            4 => $encoder->writeInt32($value->Int32),
            5 => $encoder->writeInt64($value->Int64),
            6 => $encoder->writeSByte($value->SByte),
            7 => $encoder->writeUInt16($value->UInt16),
            8 => $encoder->writeUInt32($value->UInt32),
            9 => $encoder->writeUInt64($value->UInt64),
            10 => $encoder->writeByte($value->Byte),
            11 => $encoder->writeDateTime($value->DateTime),
            12 => $encoder->writeGuid($value->Guid),
            13 => $encoder->writeLocalizedText($value->LocalizedText),
            14 => $encoder->writeDouble($value->Double),
            15 => $encoder->writeFloat($value->Float),
            16 => $encoder->writeString($value->String),
            17 => $encoder->writeString($value->Other),
            default => throw new EncodingException("WwMessageArgumentValueDataType: unknown union field {$switchField}."),
        };
    }

    private function decodeFields(BinaryDecoder $decoder): WwMessageArgumentValueDataType
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new WwMessageArgumentValueDataType(SwitchField: 0),
            1 => new WwMessageArgumentValueDataType(Array: $this->readArray($decoder, fn () => (new WwMessageArgumentValueDataTypeCodec())->decode($decoder)), SwitchField: 1),
            2 => new WwMessageArgumentValueDataType(Boolean: $decoder->readBoolean(), SwitchField: 2),
            3 => new WwMessageArgumentValueDataType(Int16: $decoder->readInt16(), SwitchField: 3),
            4 => new WwMessageArgumentValueDataType(Int32: $decoder->readInt32(), SwitchField: 4),
            5 => new WwMessageArgumentValueDataType(Int64: $decoder->readInt64(), SwitchField: 5),
            6 => new WwMessageArgumentValueDataType(SByte: $decoder->readSByte(), SwitchField: 6),
            7 => new WwMessageArgumentValueDataType(UInt16: $decoder->readUInt16(), SwitchField: 7),
            8 => new WwMessageArgumentValueDataType(UInt32: $decoder->readUInt32(), SwitchField: 8),
            9 => new WwMessageArgumentValueDataType(UInt64: $decoder->readUInt64(), SwitchField: 9),
            10 => new WwMessageArgumentValueDataType(Byte: $decoder->readByte(), SwitchField: 10),
            11 => new WwMessageArgumentValueDataType(DateTime: $decoder->readDateTime(), SwitchField: 11),
            12 => new WwMessageArgumentValueDataType(Guid: $decoder->readGuid(), SwitchField: 12),
            13 => new WwMessageArgumentValueDataType(LocalizedText: $decoder->readLocalizedText(), SwitchField: 13),
            14 => new WwMessageArgumentValueDataType(Double: $decoder->readDouble(), SwitchField: 14),
            15 => new WwMessageArgumentValueDataType(Float: $decoder->readFloat(), SwitchField: 15),
            16 => new WwMessageArgumentValueDataType(String: $decoder->readString(), SwitchField: 16),
            17 => new WwMessageArgumentValueDataType(Other: $decoder->readString(), SwitchField: 17),
            default => throw new EncodingException("WwMessageArgumentValueDataType: unknown union field {$switchField}."),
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
