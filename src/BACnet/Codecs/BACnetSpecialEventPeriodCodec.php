<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetSpecialEventPeriod;

/**
 * Codec for the BACnetSpecialEventPeriod structured data type.
 *
 * @generated
 */
class BACnetSpecialEventPeriodCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetSpecialEventPeriod
     */
    public function decode(BinaryDecoder $decoder): BACnetSpecialEventPeriod
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetSpecialEventPeriod(SwitchField: 0),
            1 => new BACnetSpecialEventPeriod(CalendarEntry: (new BACnetCalendarEntryCodec())->decode($decoder), SwitchField: 1),
            2 => new BACnetSpecialEventPeriod(CalendarReference: $decoder->readUInt32(), SwitchField: 2),
            default => throw new EncodingException("BACnetSpecialEventPeriod: unknown union field {$switchField}."),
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
            $value->CalendarEntry !== null => 1,
            $value->CalendarReference !== null => 2,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => (new BACnetCalendarEntryCodec())->encode($encoder, $value->CalendarEntry),
            2 => $encoder->writeUInt32($value->CalendarReference),
            default => throw new EncodingException("BACnetSpecialEventPeriod: unknown union field {$switchField}."),
        };
    }
}
