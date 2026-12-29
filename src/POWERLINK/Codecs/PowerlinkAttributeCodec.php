<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\POWERLINK\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\POWERLINK\Types\PowerlinkAttribute;

/**
 * Codec for the PowerlinkAttribute structured data type.
 *
 * @generated
 */
class PowerlinkAttributeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return PowerlinkAttribute
     */
    public function decode(BinaryDecoder $decoder): PowerlinkAttribute
    {
        return new PowerlinkAttribute(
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
