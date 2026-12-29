<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\OpenSCS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\OpenSCS\Enums;
use PhpOpcua\Nodeset\OpenSCS\Types\OPENSCSLabelCollectionDataType;

/**
 * Codec for the OPENSCSLabelCollectionDataType structured data type.
 *
 * @generated
 */
class OPENSCSLabelCollectionDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OPENSCSLabelCollectionDataType
     */
    public function decode(BinaryDecoder $decoder): OPENSCSLabelCollectionDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('OPENSCSLabelCollectionDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new OPENSCSLabelCollectionDataType(
            $decoder->readString(),
            $decoder->readString(),
            Enums\OPENSCSSerialNumberStateEnum::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            $decoder->readString(),
            $this->readArray($decoder, fn () => $decoder->readString()),
            $this->readArray($decoder, fn () => (new OPENSCSLabelDataTypeCodec())->decode($decoder)),
            ($mask & 0x1) !== 0 ? $this->readArray($decoder, fn () => (new OPENSCSKeyValueDataTypeCodec())->decode($decoder)) : null,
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
        $mask |= $value->LabelCollectionProperties !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->ID);
        $encoder->writeString($value->Description);
        $encoder->writeInt32($value->State instanceof Enums\OPENSCSSerialNumberStateEnum ? $value->State->value : $value->State);
        $encoder->writeString($value->AssociatedPoolID);
        $this->writeArray($encoder, $value->SerialNumbers, fn ($item) => $encoder->writeString($item));
        $this->writeArray($encoder, $value->LabelCollection, fn ($item) => (new OPENSCSLabelDataTypeCodec())->encode($encoder, $item));
        if ($value->LabelCollectionProperties !== null) {
            $this->writeArray($encoder, $value->LabelCollectionProperties, fn ($item) => (new OPENSCSKeyValueDataTypeCodec())->encode($encoder, $item));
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
