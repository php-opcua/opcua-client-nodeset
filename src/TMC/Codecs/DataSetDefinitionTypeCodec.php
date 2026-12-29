<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\TMC\Types\DataSetDefinitionType;

/**
 * Codec for the DataSetDefinitionType structured data type.
 *
 * @generated
 */
class DataSetDefinitionTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return DataSetDefinitionType
     */
    public function decode(BinaryDecoder $decoder): DataSetDefinitionType
    {
        return new DataSetDefinitionType(
            $decoder->readString(),
            $decoder->readLocalizedText(),
            $this->readArray($decoder, fn () => (new DataDefinitionTypeCodec())->decode($decoder)),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeString($value->ID);
        $encoder->writeLocalizedText($value->Description);
        $this->writeArray($encoder, $value->Definitions, fn ($item) => (new DataDefinitionTypeCodec())->encode($encoder, $item));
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
