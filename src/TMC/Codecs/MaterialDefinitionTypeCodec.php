<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\TMC\Types\MaterialDefinitionType;

/**
 * Codec for the MaterialDefinitionType structured data type.
 *
 * @generated
 */
class MaterialDefinitionTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return MaterialDefinitionType
     */
    public function decode(BinaryDecoder $decoder): MaterialDefinitionType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0xF) !== 0) {
            throw new EncodingException(sprintf('MaterialDefinitionType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new MaterialDefinitionType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readLocalizedText(),
            (new EUInformationCodec())->decode($decoder),
            $decoder->readBoolean(),
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            ($mask & 0x2) !== 0 ? $decoder->readString() : null,
            ($mask & 0x4) !== 0 ? $decoder->readUInt32() : null,
            ($mask & 0x8) !== 0 ? $this->readArray($decoder, fn () => (new DataValueTypeCodec())->decode($decoder)) : null,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $mask = 0;
        $mask |= $value->GroupID !== null ? 0x1 : 0;
        $mask |= $value->ParentGroupID !== null ? 0x2 : 0;
        $mask |= $value->ShelfLife !== null ? 0x4 : 0;
        $mask |= $value->Properties !== null ? 0x8 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->ID);
        $encoder->writeString($value->MES_ID);
        $encoder->writeLocalizedText($value->Description);
        (new EUInformationCodec())->encode($encoder, $value->BaseUnitOfMeasure);
        $encoder->writeBoolean($value->BatchManaged);
        if ($value->GroupID !== null) {
            $encoder->writeString($value->GroupID);
        }
        if ($value->ParentGroupID !== null) {
            $encoder->writeString($value->ParentGroupID);
        }
        if ($value->ShelfLife !== null) {
            $encoder->writeUInt32($value->ShelfLife);
        }
        if ($value->Properties !== null) {
            $this->writeArray($encoder, $value->Properties, fn ($item) => (new DataValueTypeCodec())->encode($encoder, $item));
        }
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
