<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\PROFINET\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\PROFINET\Types\PnDeviceRoleOptionSet;

/**
 * Codec for the PnDeviceRoleOptionSet structured data type.
 *
 * @generated
 */
class PnDeviceRoleOptionSetCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return PnDeviceRoleOptionSet
     */
    public function decode(BinaryDecoder $decoder): PnDeviceRoleOptionSet
    {
        return new PnDeviceRoleOptionSet(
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
