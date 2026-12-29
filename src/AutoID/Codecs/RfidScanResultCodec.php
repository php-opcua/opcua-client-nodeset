<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\RfidScanResult;

/**
 * Codec for the RfidScanResult structured data type.
 *
 * @generated
 */
class RfidScanResultCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RfidScanResult
     */
    public function decode(BinaryDecoder $decoder): RfidScanResult
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('RfidScanResult: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RfidScanResult(
            $decoder->readString(),
            (new ScanDataCodec())->decode($decoder),
            $decoder->readDateTime(),
            ($mask & 0x1) !== 0 ? (new LocationCodec())->decode($decoder) : null,
            $this->readArray($decoder, fn () => (new RfidSightingCodec())->decode($decoder)),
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
        $mask |= $value->Location !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->CodeType);
        (new ScanDataCodec())->encode($encoder, $value->ScanData);
        $encoder->writeDateTime($value->Timestamp);
        if ($value->Location !== null) {
            (new LocationCodec())->encode($encoder, $value->Location);
        }
        $this->writeArray($encoder, $value->Sighting, fn ($item) => (new RfidSightingCodec())->encode($encoder, $item));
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
