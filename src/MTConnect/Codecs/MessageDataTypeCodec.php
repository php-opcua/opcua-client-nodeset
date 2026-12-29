<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MTConnect\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MTConnect\Types\MessageDataType;

/**
 * Codec for the MessageDataType structured data type.
 *
 * @generated
 */
class MessageDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return MessageDataType
     */
    public function decode(BinaryDecoder $decoder): MessageDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('MessageDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new MessageDataType(
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            $decoder->readString(),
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
        $mask |= $value->NativeCode !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        if ($value->NativeCode !== null) {
            $encoder->writeString($value->NativeCode);
        }
        $encoder->writeString($value->Text);
    }
}
