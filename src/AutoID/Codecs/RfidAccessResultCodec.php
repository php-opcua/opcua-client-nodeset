<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\RfidAccessResult;

/**
 * Codec for the RfidAccessResult structured data type.
 *
 * @generated
 */
class RfidAccessResultCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RfidAccessResult
     */
    public function decode(BinaryDecoder $decoder): RfidAccessResult
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3FF) !== 0) {
            throw new EncodingException(sprintf('RfidAccessResult: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RfidAccessResult(
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            ($mask & 0x2) !== 0 ? (new ScanDataCodec())->decode($decoder) : null,
            ($mask & 0x4) !== 0 ? $decoder->readDateTime() : null,
            ($mask & 0x8) !== 0 ? $decoder->readString() : null,
            ($mask & 0x10) !== 0 ? (new ScanDataCodec())->decode($decoder) : null,
            ($mask & 0x20) !== 0 ? $decoder->readInt32() : null,
            ($mask & 0x40) !== 0 ? $decoder->readInt32() : null,
            ($mask & 0x80) !== 0 ? $decoder->readUInt16() : null,
            ($mask & 0x100) !== 0 ? $decoder->readString() : null,
            ($mask & 0x200) !== 0 ? $decoder->readInt32() : null,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $mask = 0;
        $mask |= $value->CodeType !== null ? 0x1 : 0;
        $mask |= $value->Identifier !== null ? 0x2 : 0;
        $mask |= $value->Timestamp !== null ? 0x4 : 0;
        $mask |= $value->CodeTypeRWData !== null ? 0x8 : 0;
        $mask |= $value->RWData !== null ? 0x10 : 0;
        $mask |= $value->Antenna !== null ? 0x20 : 0;
        $mask |= $value->CurrentPowerLevel !== null ? 0x40 : 0;
        $mask |= $value->PC !== null ? 0x80 : 0;
        $mask |= $value->Polarization !== null ? 0x100 : 0;
        $mask |= $value->Strength !== null ? 0x200 : 0;
        $encoder->writeUInt32($mask);
        if ($value->CodeType !== null) {
            $encoder->writeString($value->CodeType);
        }
        if ($value->Identifier !== null) {
            (new ScanDataCodec())->encode($encoder, $value->Identifier);
        }
        if ($value->Timestamp !== null) {
            $encoder->writeDateTime($value->Timestamp);
        }
        if ($value->CodeTypeRWData !== null) {
            $encoder->writeString($value->CodeTypeRWData);
        }
        if ($value->RWData !== null) {
            (new ScanDataCodec())->encode($encoder, $value->RWData);
        }
        if ($value->Antenna !== null) {
            $encoder->writeInt32($value->Antenna);
        }
        if ($value->CurrentPowerLevel !== null) {
            $encoder->writeInt32($value->CurrentPowerLevel);
        }
        if ($value->PC !== null) {
            $encoder->writeUInt16($value->PC);
        }
        if ($value->Polarization !== null) {
            $encoder->writeString($value->Polarization);
        }
        if ($value->Strength !== null) {
            $encoder->writeInt32($value->Strength);
        }
    }
}
