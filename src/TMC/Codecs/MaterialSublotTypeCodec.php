<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\TMC\Types\MaterialSublotType;

/**
 * Codec for the MaterialSublotType structured data type.
 *
 * @generated
 */
class MaterialSublotTypeCodec implements ExtensionObjectCodec
{
    private const MAX_NESTING_DEPTH = 64;

    private static int $depth = 0;

    /**
     * @param BinaryDecoder $decoder
     * @return MaterialSublotType
     */
    public function decode(BinaryDecoder $decoder): MaterialSublotType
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
        $mask = 0;
        $mask |= $value->CarrierID !== null ? 0x1 : 0;
        $mask |= $value->RelativePositionID !== null ? 0x2 : 0;
        $mask |= $value->ParentSublotID !== null ? 0x4 : 0;
        $mask |= $value->Sublots !== null ? 0x8 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->ID);
        $encoder->writeString($value->MES_ID);
        (new MaterialLotTypeCodec())->encode($encoder, $value->MaterialLot);
        $encoder->writeString($value->MaterialStorageLocationID);
        $encoder->writeDouble($value->Quantity);
        if ($value->CarrierID !== null) {
            $encoder->writeString($value->CarrierID);
        }
        if ($value->RelativePositionID !== null) {
            $encoder->writeString($value->RelativePositionID);
        }
        if ($value->ParentSublotID !== null) {
            $encoder->writeString($value->ParentSublotID);
        }
        if ($value->Sublots !== null) {
            $this->writeArray($encoder, $value->Sublots, fn ($item) => (new MaterialSublotTypeCodec())->encode($encoder, $item));
        }
    }

    private function decodeFields(BinaryDecoder $decoder): MaterialSublotType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0xF) !== 0) {
            throw new EncodingException(sprintf('MaterialSublotType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new MaterialSublotType(
            $decoder->readString(),
            $decoder->readString(),
            (new MaterialLotTypeCodec())->decode($decoder),
            $decoder->readString(),
            $decoder->readDouble(),
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            ($mask & 0x2) !== 0 ? $decoder->readString() : null,
            ($mask & 0x4) !== 0 ? $decoder->readString() : null,
            ($mask & 0x8) !== 0 ? $this->readArray($decoder, fn () => (new MaterialSublotTypeCodec())->decode($decoder)) : null,
        );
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
