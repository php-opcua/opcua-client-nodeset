<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\RtlsLocationResult;

/**
 * Codec for the RtlsLocationResult structured data type.
 *
 * @generated
 */
class RtlsLocationResultCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RtlsLocationResult
     */
    public function decode(BinaryDecoder $decoder): RtlsLocationResult
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('RtlsLocationResult: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RtlsLocationResult(
            $decoder->readString(),
            (new ScanDataCodec())->decode($decoder),
            $decoder->readDateTime(),
            ($mask & 0x1) !== 0 ? (new LocationCodec())->decode($decoder) : null,
            $decoder->readDouble(),
            $decoder->readDouble(),
            (new RotationCodec())->decode($decoder),
            $decoder->readDateTime(),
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
        $mask |= $value->Location !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->CodeType);
        (new ScanDataCodec())->encode($encoder, $value->ScanData);
        $encoder->writeDateTime($value->Timestamp);
        if ($value->Location !== null) {
            (new LocationCodec())->encode($encoder, $value->Location);
        }
        $encoder->writeDouble($value->Speed);
        $encoder->writeDouble($value->Heading);
        (new RotationCodec())->encode($encoder, $value->Rotation);
        $encoder->writeDateTime($value->ReceiveTime);
    }
}
