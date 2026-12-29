<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MetalForming\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MetalForming\Types\CyclicPartInformationDataType;

/**
 * Codec for the CyclicPartInformationDataType structured data type.
 *
 * @generated
 */
class CyclicPartInformationDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return CyclicPartInformationDataType
     */
    public function decode(BinaryDecoder $decoder): CyclicPartInformationDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('CyclicPartInformationDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new CyclicPartInformationDataType(
            $decoder->readUInt32(),
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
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
        $mask |= $value->PartId !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeUInt32($value->CycleCount);
        if ($value->PartId !== null) {
            $encoder->writeString($value->PartId);
        }
    }
}
