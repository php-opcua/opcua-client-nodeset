<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\POWERLINK\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\POWERLINK\Types\ErrorRegisterBits;

/**
 * Codec for the ErrorRegisterBits structured data type.
 *
 * @generated
 */
class ErrorRegisterBitsCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ErrorRegisterBits
     */
    public function decode(BinaryDecoder $decoder): ErrorRegisterBits
    {
        return new ErrorRegisterBits(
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
