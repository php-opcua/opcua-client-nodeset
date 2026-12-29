<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\GPOS\Types\GlobalPositionDataType;

/**
 * Codec for the GlobalPositionDataType structured data type.
 *
 * @generated
 */
class GlobalPositionDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return GlobalPositionDataType
     */
    public function decode(BinaryDecoder $decoder): GlobalPositionDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x7) !== 0) {
            throw new EncodingException(sprintf('GlobalPositionDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new GlobalPositionDataType(
            $decoder->readDouble(),
            $decoder->readDouble(),
            ($mask & 0x1) !== 0 ? $decoder->readDouble() : null,
            ($mask & 0x2) !== 0 ? $decoder->readDouble() : null,
            ($mask & 0x4) !== 0 ? $decoder->readFloat() : null,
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
        $mask |= $value->Elevation !== null ? 0x1 : 0;
        $mask |= $value->Accuracy !== null ? 0x2 : 0;
        $mask |= $value->Floor !== null ? 0x4 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeDouble($value->Longitude);
        $encoder->writeDouble($value->Latitude);
        if ($value->Elevation !== null) {
            $encoder->writeDouble($value->Elevation);
        }
        if ($value->Accuracy !== null) {
            $encoder->writeDouble($value->Accuracy);
        }
        if ($value->Floor !== null) {
            $encoder->writeFloat($value->Floor);
        }
    }
}
