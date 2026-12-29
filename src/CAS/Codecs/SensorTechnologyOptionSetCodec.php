<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\CAS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\CAS\Types\SensorTechnologyOptionSet;

/**
 * Codec for the SensorTechnologyOptionSet structured data type.
 *
 * @generated
 */
class SensorTechnologyOptionSetCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return SensorTechnologyOptionSet
     */
    public function decode(BinaryDecoder $decoder): SensorTechnologyOptionSet
    {
        return new SensorTechnologyOptionSet(
            $decoder->readByteString(),
            $decoder->readByteString(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeByteString($value->Value);
        $encoder->writeByteString($value->ValidBits);
    }
}
