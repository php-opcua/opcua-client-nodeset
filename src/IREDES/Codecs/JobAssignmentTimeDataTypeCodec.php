<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\IREDES\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\IREDES\Types\JobAssignmentTimeDataType;

/**
 * Codec for the JobAssignmentTimeDataType structured data type.
 *
 * @generated
 */
class JobAssignmentTimeDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return JobAssignmentTimeDataType
     */
    public function decode(BinaryDecoder $decoder): JobAssignmentTimeDataType
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new JobAssignmentTimeDataType(SwitchField: 0),
            1 => new JobAssignmentTimeDataType(ExpectedFinishTime: $decoder->readDateTime(), SwitchField: 1),
            2 => new JobAssignmentTimeDataType(ExpectedDuration: $decoder->readDouble(), SwitchField: 2),
            default => throw new EncodingException("JobAssignmentTimeDataType: unknown union field {$switchField}."),
        };
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $switchField = $value->SwitchField ?? match (true) {
            $value->ExpectedFinishTime !== null => 1,
            $value->ExpectedDuration !== null => 2,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeDateTime($value->ExpectedFinishTime),
            2 => $encoder->writeDouble($value->ExpectedDuration),
            default => throw new EncodingException("JobAssignmentTimeDataType: unknown union field {$switchField}."),
        };
    }
}
