<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\OpenSCS\Enums;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSSNCollectionDataType;

/**
 * Codec for the OPENSCSSNCollectionDataType structured data type.
 *
 * @generated
 */
class OPENSCSSNCollectionDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSSNCollectionDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSSNCollectionDataType
    {
        return new OPENSCSSNCollectionDataType(
            $decoder->readString(),
            $decoder->readString(),
            Enums\OPENSCSSerialNumberStateEnum::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            $decoder->readString(),
            $this->readArray($decoder, fn () => $decoder->readString()),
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
        $encoder->writeString($value->Description);
        $encoder->writeInt32($value->State instanceof Enums\OPENSCSSerialNumberStateEnum ? $value->State->value : $value->State);
        $encoder->writeString($value->AssociatedPoolID);
        $this->writeArray($encoder, $value->SerialNumbers, fn ($item) => $encoder->writeString($item));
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
