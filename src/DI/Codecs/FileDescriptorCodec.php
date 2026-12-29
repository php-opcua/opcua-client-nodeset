<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\DI\Enums;
use PhpOpcua\Nodeset\DI\Types\FileDescriptor;

/**
 * Codec for the FileDescriptor structured data type.
 *
 * @generated
 */
class FileDescriptorCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return FileDescriptor
     */
    public function decode(BinaryDecoder $decoder): FileDescriptor
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3) !== 0) {
            throw new EncodingException(sprintf('FileDescriptor: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new FileDescriptor(
            Enums\FileType::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            $decoder->readString(),
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            ($mask & 0x2) !== 0 ? $decoder->readString() : null,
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
        $mask |= $value->MimeType !== null ? 0x1 : 0;
        $mask |= $value->Language !== null ? 0x2 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeInt32($value->FileType instanceof Enums\FileType ? $value->FileType->value : $value->FileType);
        $encoder->writeString($value->FileName);
        if ($value->MimeType !== null) {
            $encoder->writeString($value->MimeType);
        }
        if ($value->Language !== null) {
            $encoder->writeString($value->Language);
        }
    }
}
