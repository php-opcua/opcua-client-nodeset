<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MachineVision\Types\ProcessingTimesDataType;

/**
 * Codec for the ProcessingTimesDataType structured data type.
 *
 * @generated
 */
class ProcessingTimesDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ProcessingTimesDataType
     */
    public function decode(BinaryDecoder $decoder): ProcessingTimesDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3) !== 0) {
            throw new EncodingException(sprintf('ProcessingTimesDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new ProcessingTimesDataType(
            $decoder->readDateTime(),
            $decoder->readDateTime(),
            ($mask & 0x1) !== 0 ? $decoder->readDouble() : null,
            ($mask & 0x2) !== 0 ? $decoder->readDouble() : null,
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
        $mask |= $value->AcquisitionDuration !== null ? 0x1 : 0;
        $mask |= $value->ProcessingDuration !== null ? 0x2 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeDateTime($value->StartTime);
        $encoder->writeDateTime($value->EndTime);
        if ($value->AcquisitionDuration !== null) {
            $encoder->writeDouble($value->AcquisitionDuration);
        }
        if ($value->ProcessingDuration !== null) {
            $encoder->writeDouble($value->ProcessingDuration);
        }
    }
}
