<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\GPOS\Types\_3DGeographicCoordinateDataType;

/**
 * Codec for the _3DGeographicCoordinateDataType structured data type.
 *
 * @generated
 */
class _3DGeographicCoordinateDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return _3DGeographicCoordinateDataType
     */
    public function decode(BinaryDecoder $decoder): _3DGeographicCoordinateDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('_3DGeographicCoordinateDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new _3DGeographicCoordinateDataType(
            $decoder->readDouble(),
            $decoder->readDouble(),
            ($mask & 0x1) !== 0 ? $decoder->readDouble() : null,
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
        $encoder->writeUInt32($mask);
        $encoder->writeDouble($value->Longitude);
        $encoder->writeDouble($value->Latitude);
        if ($value->Elevation !== null) {
            $encoder->writeDouble($value->Elevation);
        }
    }
}
