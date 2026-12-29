<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Enums;
use PhpOpcua\Nodeset\BACnet\Types\BACnetDate;

/**
 * Codec for the BACnetDate structured data type.
 *
 * @generated
 */
class BACnetDateCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetDate
     */
    public function decode(BinaryDecoder $decoder): BACnetDate
    {
        return new BACnetDate(
            $decoder->readUInt16(),
            Enums\BACnetMonth::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetDayOfMonth::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetDayOfWeek::tryFrom($raw = $decoder->readInt32()) ?? $raw,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeUInt16($value->Year);
        $encoder->writeInt32($value->Month instanceof Enums\BACnetMonth ? $value->Month->value : $value->Month);
        $encoder->writeInt32($value->DayOfMonth instanceof Enums\BACnetDayOfMonth ? $value->DayOfMonth->value : $value->DayOfMonth);
        $encoder->writeInt32($value->DayOfWeek instanceof Enums\BACnetDayOfWeek ? $value->DayOfWeek->value : $value->DayOfWeek);
    }
}
