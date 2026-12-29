<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\Pumps\Types\OfferedFieldbusesOptionSet;

/**
 * Codec for the OfferedFieldbusesOptionSet structured data type.
 *
 * @generated
 */
class OfferedFieldbusesOptionSetCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return OfferedFieldbusesOptionSet
     */
    public function decode(BinaryDecoder $decoder): OfferedFieldbusesOptionSet
    {
        return new OfferedFieldbusesOptionSet(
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
