<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSLabelDataType;

/**
 * Codec for the OPENSCSLabelDataType structured data type.
 *
 * @generated
 */
class OPENSCSLabelDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSLabelDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSLabelDataType
    {
        return new OPENSCSLabelDataType(
            $decoder->readString(),
            $this->readArray($decoder, fn () => (new OPENSCSKeyValueDataTypeCodec())->decode($decoder)),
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
        $this->writeArray($encoder, $value->LabelProperties, fn ($item) => (new OPENSCSKeyValueDataTypeCodec())->encode($encoder, $item));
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
