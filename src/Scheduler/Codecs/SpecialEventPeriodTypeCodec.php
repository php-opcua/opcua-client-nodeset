<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scheduler\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Scheduler\Types\SpecialEventPeriodType;

/**
 * Codec for the SpecialEventPeriodType structured data type.
 *
 * @generated
 */
class SpecialEventPeriodTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return SpecialEventPeriodType
     */
    public function decode(BinaryDecoder $decoder): SpecialEventPeriodType
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new SpecialEventPeriodType(SwitchField: 0),
            1 => new SpecialEventPeriodType(CalendarEntry: (new CalendarEntryTypeCodec())->decode($decoder), SwitchField: 1),
            2 => new SpecialEventPeriodType(CalendarReference: $decoder->readNodeId(), SwitchField: 2),
            default => throw new EncodingException("SpecialEventPeriodType: unknown union field {$switchField}."),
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
            1 => (new CalendarEntryTypeCodec())->encode($encoder, $value->CalendarEntry),
            2 => $encoder->writeNodeId($value->CalendarReference),
            default => throw new EncodingException("SpecialEventPeriodType: unknown union field {$switchField}."),
        };
    }
}
