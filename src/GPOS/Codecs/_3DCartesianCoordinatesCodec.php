<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\GPOS\Types\_3DCartesianCoordinates;

/**
 * Codec for the _3DCartesianCoordinates structured data type.
 *
 * @generated
 */
class _3DCartesianCoordinatesCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return _3DCartesianCoordinates
     */
    public function decode(BinaryDecoder $decoder): _3DCartesianCoordinates
    {
        return new _3DCartesianCoordinates(
            $decoder->readDouble(),
            $decoder->readDouble(),
            $decoder->readDouble(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeDouble($value->X);
        $encoder->writeDouble($value->Y);
        $encoder->writeDouble($value->Z);
    }
}
