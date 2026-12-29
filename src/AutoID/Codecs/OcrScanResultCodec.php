<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\OcrScanResult;

/**
 * Codec for the OcrScanResult structured data type.
 *
 * @generated
 */
class OcrScanResultCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OcrScanResult
     */
    public function decode(BinaryDecoder $decoder): OcrScanResult
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x7) !== 0) {
            throw new EncodingException(sprintf('OcrScanResult: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new OcrScanResult(
            $decoder->readString(),
            (new ScanDataCodec())->decode($decoder),
            $decoder->readDateTime(),
            ($mask & 0x1) !== 0 ? (new LocationCodec())->decode($decoder) : null,
            $decoder->readNodeId(),
            $decoder->readByte(),
            (new PositionCodec())->decode($decoder),
            ($mask & 0x2) !== 0 ? $decoder->readString() : null,
            ($mask & 0x4) !== 0 ? $decoder->readDateTime() : null,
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
        $mask |= $value->Font !== null ? 0x2 : 0;
        $mask |= $value->DecodingTime !== null ? 0x4 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->CodeType);
        (new ScanDataCodec())->encode($encoder, $value->ScanData);
        $encoder->writeDateTime($value->Timestamp);
        if ($value->Location !== null) {
            (new LocationCodec())->encode($encoder, $value->Location);
        }
        $encoder->writeNodeId($value->ImageId);
        $encoder->writeByte($value->Quality);
        (new PositionCodec())->encode($encoder, $value->Position);
        if ($value->Font !== null) {
            $encoder->writeString($value->Font);
        }
        if ($value->DecodingTime !== null) {
            $encoder->writeDateTime($value->DecodingTime);
        }
    }
}
