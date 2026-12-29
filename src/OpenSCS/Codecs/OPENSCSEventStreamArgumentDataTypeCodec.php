<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSEventStreamArgumentDataType;

/**
 * Codec for the OPENSCSEventStreamArgumentDataType structured data type.
 *
 * @generated
 */
class OPENSCSEventStreamArgumentDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSEventStreamArgumentDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSEventStreamArgumentDataType
    {
        return new OPENSCSEventStreamArgumentDataType(
            $decoder->readString(),
            $decoder->readString(),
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
        $encoder->writeString($value->SNFormat);
        $encoder->writeString($value->ParentSNFormat);
        $encoder->writeString($value->PackedElementSNFormat);
        $this->writeArray($encoder, $value->EventContext, fn ($item) => (new OPENSCSKeyValueDataTypeCodec())->encode($encoder, $item));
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
