<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\Pumps\Types\ExplosionZoneOptionSet;

/**
 * Codec for the ExplosionZoneOptionSet structured data type.
 *
 * @generated
 */
class ExplosionZoneOptionSetCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ExplosionZoneOptionSet
     */
    public function decode(BinaryDecoder $decoder): ExplosionZoneOptionSet
    {
        return new ExplosionZoneOptionSet(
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
