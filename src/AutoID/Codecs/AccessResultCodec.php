<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Types\AccessResult;

/**
 * Codec for the AccessResult structured data type.
 *
 * @generated
 */
class AccessResultCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return AccessResult
     */
    public function decode(BinaryDecoder $decoder): AccessResult
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x7) !== 0) {
            throw new EncodingException(sprintf('AccessResult: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new AccessResult(
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            ($mask & 0x2) !== 0 ? (new ScanDataCodec())->decode($decoder) : null,
            ($mask & 0x4) !== 0 ? $decoder->readDateTime() : null,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $mask = 0;
        $mask |= $value->CodeType !== null ? 0x1 : 0;
        $mask |= $value->Identifier !== null ? 0x2 : 0;
        $mask |= $value->Timestamp !== null ? 0x4 : 0;
        $encoder->writeUInt32($mask);
        if ($value->CodeType !== null) {
            $encoder->writeString($value->CodeType);
        }
        if ($value->Identifier !== null) {
            (new ScanDataCodec())->encode($encoder, $value->Identifier);
        }
        if ($value->Timestamp !== null) {
            $encoder->writeDateTime($value->Timestamp);
        }
    }
}
