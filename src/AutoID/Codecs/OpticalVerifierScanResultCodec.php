<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\OpticalVerifierScanResult;

/**
 * Codec for the OpticalVerifierScanResult structured data type.
 *
 * @generated
 */
class OpticalVerifierScanResultCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OpticalVerifierScanResult
     */
    public function decode(BinaryDecoder $decoder): OpticalVerifierScanResult
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1F) !== 0) {
            throw new EncodingException(sprintf('OpticalVerifierScanResult: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new OpticalVerifierScanResult(
            $decoder->readString(),
            (new ScanDataCodec())->decode($decoder),
            $decoder->readDateTime(),
            ($mask & 0x1) !== 0 ? (new LocationCodec())->decode($decoder) : null,
            ($mask & 0x2) !== 0 ? $decoder->readFloat() : null,
            ($mask & 0x4) !== 0 ? (new PositionCodec())->decode($decoder) : null,
            ($mask & 0x8) !== 0 ? $decoder->readString() : null,
            ($mask & 0x10) !== 0 ? $decoder->readNodeId() : null,
            $decoder->readString(),
            $decoder->readInt16(),
            $decoder->readInt16(),
            $decoder->readInt16(),
            $decoder->readInt16(),
            $decoder->readInt16(),
            $decoder->readInt16(),
            $decoder->readInt16(),
            $decoder->readInt16(),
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
        $mask |= $value->Grade !== null ? 0x2 : 0;
        $mask |= $value->Position !== null ? 0x4 : 0;
        $mask |= $value->Symbology !== null ? 0x8 : 0;
        $mask |= $value->ImageId !== null ? 0x10 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->CodeType);
        (new ScanDataCodec())->encode($encoder, $value->ScanData);
        $encoder->writeDateTime($value->Timestamp);
        if ($value->Location !== null) {
            (new LocationCodec())->encode($encoder, $value->Location);
        }
        if ($value->Grade !== null) {
            $encoder->writeFloat($value->Grade);
        }
        if ($value->Position !== null) {
            (new PositionCodec())->encode($encoder, $value->Position);
        }
        if ($value->Symbology !== null) {
            $encoder->writeString($value->Symbology);
        }
        if ($value->ImageId !== null) {
            $encoder->writeNodeId($value->ImageId);
        }
        $encoder->writeString($value->IsoGrade);
        $encoder->writeInt16($value->RMin);
        $encoder->writeInt16($value->SymbolContrast);
        $encoder->writeInt16($value->ECMin);
        $encoder->writeInt16($value->Modulation);
        $encoder->writeInt16($value->Defects);
        $encoder->writeInt16($value->Decodability);
        $encoder->writeInt16($value->Decode);
        $encoder->writeInt16($value->PrintGain);
    }
}
