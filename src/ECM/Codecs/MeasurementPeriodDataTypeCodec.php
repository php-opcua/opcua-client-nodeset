<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\ECM\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\ECM\Enums;
use PhpOpcua\Nodeset\ECM\Types\MeasurementPeriodDataType;

/**
 * Codec for the MeasurementPeriodDataType structured data type.
 *
 * @generated
 */
class MeasurementPeriodDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return MeasurementPeriodDataType
     */
    public function decode(BinaryDecoder $decoder): MeasurementPeriodDataType
    {
        return new MeasurementPeriodDataType(
            $decoder->readDouble(),
            Enums\MeasurementPeriodEnum::tryFrom($raw = $decoder->readInt32()) ?? $raw,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeDouble($value->Duration);
        $encoder->writeInt32($value->Definition instanceof Enums\MeasurementPeriodEnum ? $value->Definition->value : $value->Definition);
    }
}
