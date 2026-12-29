<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\ScanData;

/**
 * Codec for the ScanData structured data type.
 *
 * @generated
 */
class ScanDataCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ScanData
     */
    public function decode(BinaryDecoder $decoder): ScanData
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new ScanData(SwitchField: 0),
            1 => new ScanData(ByteString: $decoder->readByteString(), SwitchField: 1),
            2 => new ScanData(String: $decoder->readString(), SwitchField: 2),
            3 => new ScanData(Epc: (new ScanDataEpcCodec())->decode($decoder), SwitchField: 3),
            4 => new ScanData(Custom: $decoder->readVariant(), SwitchField: 4),
            default => throw new EncodingException("ScanData: unknown union field {$switchField}."),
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
            $value->ByteString !== null => 1,
            $value->String !== null => 2,
            $value->Epc !== null => 3,
            $value->Custom !== null => 4,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeByteString($value->ByteString),
            2 => $encoder->writeString($value->String),
            3 => (new ScanDataEpcCodec())->encode($encoder, $value->Epc),
            4 => $encoder->writeVariant($value->Custom),
            default => throw new EncodingException("ScanData: unknown union field {$switchField}."),
        };
    }
}
