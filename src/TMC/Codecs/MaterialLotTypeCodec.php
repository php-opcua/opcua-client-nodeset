<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\TMC\Enums;
use PhpOpcua\Nodeset\TMC\Types\MaterialLotType;

/**
 * Codec for the MaterialLotType structured data type.
 *
 * @generated
 */
class MaterialLotTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return MaterialLotType
     */
    public function decode(BinaryDecoder $decoder): MaterialLotType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3) !== 0) {
            throw new EncodingException(sprintf('MaterialLotType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new MaterialLotType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readLocalizedText(),
            (new MaterialDefinitionTypeCodec())->decode($decoder),
            Enums\MaterialStockStatusEnumeration::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            $decoder->readDateTime(),
            ($mask & 0x1) !== 0 ? $decoder->readDateTime() : null,
            ($mask & 0x2) !== 0 ? $this->readArray($decoder, fn () => (new DataValueTypeCodec())->decode($decoder)) : null,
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
        $mask |= $value->BestUsedBeforeDate !== null ? 0x1 : 0;
        $mask |= $value->Properties !== null ? 0x2 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->ID);
        $encoder->writeString($value->MES_ID);
        $encoder->writeLocalizedText($value->Description);
        (new MaterialDefinitionTypeCodec())->encode($encoder, $value->MaterialDefinition);
        $encoder->writeInt32($value->Status instanceof Enums\MaterialStockStatusEnumeration ? $value->Status->value : $value->Status);
        $encoder->writeDateTime($value->ProductionDate);
        if ($value->BestUsedBeforeDate !== null) {
            $encoder->writeDateTime($value->BestUsedBeforeDate);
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
