<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Woodworking\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Woodworking\Types\WwMessageArgumentDataType;

/**
 * Codec for the WwMessageArgumentDataType structured data type.
 *
 * @generated
 */
class WwMessageArgumentDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return WwMessageArgumentDataType
     */
    public function decode(BinaryDecoder $decoder): WwMessageArgumentDataType
    {
        return new WwMessageArgumentDataType(
            $decoder->readString(),
            $decoder->readNodeId(),
            $decoder->readInt32(),
            $this->readArray($decoder, fn () => $decoder->readUInt32()),
            $decoder->readLocalizedText(),
            (new WwMessageArgumentValueDataTypeCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeString($value->Name);
        $encoder->writeNodeId($value->DataType);
        $encoder->writeInt32($value->ValueRank);
        $this->writeArray($encoder, $value->ArrayDimensions, fn ($item) => $encoder->writeUInt32($item));
        $encoder->writeLocalizedText($value->Description);
        (new WwMessageArgumentValueDataTypeCodec())->encode($encoder, $value->Value);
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
