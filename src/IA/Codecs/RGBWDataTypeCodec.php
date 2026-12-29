<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\IA\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\IA\Types\RGBWDataType;

/**
 * Codec for the RGBWDataType structured data type.
 *
 * @generated
 */
class RGBWDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RGBWDataType
     */
    public function decode(BinaryDecoder $decoder): RGBWDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('RGBWDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RGBWDataType(
            $decoder->readByte(),
            $decoder->readByte(),
            $decoder->readByte(),
            ($mask & 0x1) !== 0 ? $decoder->readByte() : null,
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
        $mask |= $value->White !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeByte($value->Red);
        $encoder->writeByte($value->Green);
        $encoder->writeByte($value->Blue);
        if ($value->White !== null) {
            $encoder->writeByte($value->White);
        }
    }
}
