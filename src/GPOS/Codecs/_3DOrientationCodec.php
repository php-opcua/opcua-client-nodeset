<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\GPOS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\GPOS\Types\_3DOrientation;

/**
 * Codec for the _3DOrientation structured data type.
 *
 * @generated
 */
class _3DOrientationCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return _3DOrientation
     */
    public function decode(BinaryDecoder $decoder): _3DOrientation
    {
        return new _3DOrientation(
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
        $encoder->writeDouble($value->A);
        $encoder->writeDouble($value->B);
        $encoder->writeDouble($value->C);
    }
}
