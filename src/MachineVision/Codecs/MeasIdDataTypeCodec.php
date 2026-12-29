<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MachineVision\Types\MeasIdDataType;

/**
 * Codec for the MeasIdDataType structured data type.
 *
 * @generated
 */
class MeasIdDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return MeasIdDataType
     */
    public function decode(BinaryDecoder $decoder): MeasIdDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('MeasIdDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new MeasIdDataType(
            $decoder->readString(),
            ($mask & 0x1) !== 0 ? $decoder->readLocalizedText() : null,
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
        $mask |= $value->Description !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->Id);
        if ($value->Description !== null) {
            $encoder->writeLocalizedText($value->Description);
        }
    }
}
