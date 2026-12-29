<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\GPOS\Types\GlobalLocationDataType;

/**
 * Codec for the GlobalLocationDataType structured data type.
 *
 * @generated
 */
class GlobalLocationDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return GlobalLocationDataType
     */
    public function decode(BinaryDecoder $decoder): GlobalLocationDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('GlobalLocationDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new GlobalLocationDataType(
            (new GlobalPositionDataTypeCodec())->decode($decoder),
            ($mask & 0x1) !== 0 ? (new _3DOrientationCodec())->decode($decoder) : null,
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
        $mask |= $value->Orientation !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        (new GlobalPositionDataTypeCodec())->encode($encoder, $value->Position);
        if ($value->Orientation !== null) {
            (new _3DOrientationCodec())->encode($encoder, $value->Orientation);
        }
    }
}
