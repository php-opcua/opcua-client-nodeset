<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\Pumps\Types\DeclarationOfConformityOptionSet;

/**
 * Codec for the DeclarationOfConformityOptionSet structured data type.
 *
 * @generated
 */
class DeclarationOfConformityOptionSetCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return DeclarationOfConformityOptionSet
     */
    public function decode(BinaryDecoder $decoder): DeclarationOfConformityOptionSet
    {
        return new DeclarationOfConformityOptionSet(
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
