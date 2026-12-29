<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetCalendarEntry;

/**
 * Codec for the BACnetCalendarEntry structured data type.
 *
 * @generated
 */
class BACnetCalendarEntryCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetCalendarEntry
     */
    public function decode(BinaryDecoder $decoder): BACnetCalendarEntry
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetCalendarEntry(SwitchField: 0),
            1 => new BACnetCalendarEntry(Date: (new BACnetDateCodec())->decode($decoder), SwitchField: 1),
            2 => new BACnetCalendarEntry(DateRange: (new BACnetDateRangeCodec())->decode($decoder), SwitchField: 2),
            3 => new BACnetCalendarEntry(WeekNDay: (new BACnetWeekNDayCodec())->decode($decoder), SwitchField: 3),
            default => throw new EncodingException("BACnetCalendarEntry: unknown union field {$switchField}."),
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
            $value->WeekNDay !== null => 3,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => (new BACnetDateCodec())->encode($encoder, $value->Date),
            2 => (new BACnetDateRangeCodec())->encode($encoder, $value->DateRange),
            3 => (new BACnetWeekNDayCodec())->encode($encoder, $value->WeekNDay),
            default => throw new EncodingException("BACnetCalendarEntry: unknown union field {$switchField}."),
        };
    }
}
