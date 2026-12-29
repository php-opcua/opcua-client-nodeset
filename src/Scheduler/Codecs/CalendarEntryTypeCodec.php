<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Scheduler\Types\CalendarEntryType;

/**
 * Codec for the CalendarEntryType structured data type.
 *
 * @generated
 */
class CalendarEntryTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return CalendarEntryType
     */
    public function decode(BinaryDecoder $decoder): CalendarEntryType
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new CalendarEntryType(SwitchField: 0),
            1 => new CalendarEntryType(Date: (new DateTypeCodec())->decode($decoder), SwitchField: 1),
            2 => new CalendarEntryType(DateRange: (new DateRangeTypeCodec())->decode($decoder), SwitchField: 2),
            default => throw new EncodingException("CalendarEntryType: unknown union field {$switchField}."),
        };
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $switchField = $value->SwitchField ?? match (true) {
            $value->Date !== null => 1,
            $value->DateRange !== null => 2,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => (new DateTypeCodec())->encode($encoder, $value->Date),
            2 => (new DateRangeTypeCodec())->encode($encoder, $value->DateRange),
            default => throw new EncodingException("CalendarEntryType: unknown union field {$switchField}."),
        };
    }
}
