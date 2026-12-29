<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Scheduler\Types\SpecialEventType;

/**
 * Codec for the SpecialEventType structured data type.
 *
 * @generated
 */
class SpecialEventTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return SpecialEventType
     */
    public function decode(BinaryDecoder $decoder): SpecialEventType
    {
        return new SpecialEventType(
            (new SpecialEventPeriodTypeCodec())->decode($decoder),
            $this->readArray($decoder, fn () => (new TimeActionsTypeCodec())->decode($decoder)),
            $decoder->readByte(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new SpecialEventPeriodTypeCodec())->encode($encoder, $value->Period);
        $this->writeArray($encoder, $value->ListOfTimeActions, fn ($item) => (new TimeActionsTypeCodec())->encode($encoder, $item));
        $encoder->writeByte($value->EventPriority);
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
