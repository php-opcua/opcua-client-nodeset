<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\Location;

/**
 * Codec for the Location structured data type.
 *
 * @generated
 */
class LocationCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return Location
     */
    public function decode(BinaryDecoder $decoder): Location
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new Location(SwitchField: 0),
            1 => new Location(NMEA: $decoder->readString(), SwitchField: 1),
            2 => new Location(Local: (new LocalCoordinateCodec())->decode($decoder), SwitchField: 2),
            3 => new Location(WGS84: (new WGS84CoordinateCodec())->decode($decoder), SwitchField: 3),
            4 => new Location(Name: $decoder->readString(), SwitchField: 4),
            default => throw new EncodingException("Location: unknown union field {$switchField}."),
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
            $value->NMEA !== null => 1,
            $value->Local !== null => 2,
            $value->WGS84 !== null => 3,
            $value->Name !== null => 4,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeString($value->NMEA),
            2 => (new LocalCoordinateCodec())->encode($encoder, $value->Local),
            3 => (new WGS84CoordinateCodec())->encode($encoder, $value->WGS84),
            4 => $encoder->writeString($value->Name),
            default => throw new EncodingException("Location: unknown union field {$switchField}."),
        };
    }
}
