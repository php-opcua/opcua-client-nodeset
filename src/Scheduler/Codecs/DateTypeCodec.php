<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\Scheduler\Enums;
use PhpOpcua\Nodeset\Scheduler\Types\DateType;

/**
 * Codec for the DateType structured data type.
 *
 * @generated
 */
class DateTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return DateType
     */
    public function decode(BinaryDecoder $decoder): DateType
    {
        return new DateType(
            $decoder->readUInt16(),
            Enums\Month::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\DayOfMonth::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\DayOfWeek::tryFrom($raw = $decoder->readInt32()) ?? $raw,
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
        $encoder->writeInt32($value->Month instanceof Enums\Month ? $value->Month->value : $value->Month);
        $encoder->writeInt32($value->DayOfMonth instanceof Enums\DayOfMonth ? $value->DayOfMonth->value : $value->DayOfMonth);
        $encoder->writeInt32($value->DayOfWeek instanceof Enums\DayOfWeek ? $value->DayOfWeek->value : $value->DayOfWeek);
    }
}
