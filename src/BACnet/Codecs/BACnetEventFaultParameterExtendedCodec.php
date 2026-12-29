<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetEventFaultParameterExtended;

/**
 * Codec for the BACnetEventFaultParameterExtended structured data type.
 *
 * @generated
 */
class BACnetEventFaultParameterExtendedCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetEventFaultParameterExtended
     */
    public function decode(BinaryDecoder $decoder): BACnetEventFaultParameterExtended
    {
        return new BACnetEventFaultParameterExtended(
            $decoder->readUInt16(),
            $decoder->readVariant(),
            $this->readArray($decoder, fn () => (new BACnetEventParameterExtendedParametersCodec())->decode($decoder)),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeUInt16($value->VendorId);
        $encoder->writeVariant($value->Extended_fault_type);
        $this->writeArray($encoder, $value->Parameters, fn ($item) => (new BACnetEventParameterExtendedParametersCodec())->encode($encoder, $item));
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
