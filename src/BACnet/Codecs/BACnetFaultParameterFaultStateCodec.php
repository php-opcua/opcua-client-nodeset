<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Enums;
use PhpOpcua\Nodeset\BACnet\Types\BACnetFaultParameterFaultState;

/**
 * Codec for the BACnetFaultParameterFaultState structured data type.
 *
 * @generated
 */
class BACnetFaultParameterFaultStateCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetFaultParameterFaultState
     */
    public function decode(BinaryDecoder $decoder): BACnetFaultParameterFaultState
    {
        return new BACnetFaultParameterFaultState(
            $this->readArray($decoder, fn () => Enums\BACnetProgramStates::tryFrom($raw = $decoder->readInt32()) ?? $raw),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $this->writeArray($encoder, $value->List_of_fault_values, fn ($item) => $encoder->writeInt32($item instanceof Enums\BACnetProgramStates ? $item->value : $item));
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
