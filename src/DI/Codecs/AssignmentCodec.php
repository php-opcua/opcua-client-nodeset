<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\DI\Types\Assignment;

/**
 * Codec for the Assignment structured data type.
 *
 * @generated
 */
class AssignmentCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return Assignment
     */
    public function decode(BinaryDecoder $decoder): Assignment
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('Assignment: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new Assignment(
            $decoder->readString(),
            ($mask & 0x1) !== 0 ? $decoder->readUInt32() : null,
            $this->readArray($decoder, fn () => (new PackageTargetCodec())->decode($decoder)),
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
        $mask |= $value->InstallationOrder !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->Subpackage);
        if ($value->InstallationOrder !== null) {
            $encoder->writeUInt32($value->InstallationOrder);
        }
        $this->writeArray($encoder, $value->Targets, fn ($item) => (new PackageTargetCodec())->encode($encoder, $item));
    }

    private function readArray(BinaryDecoder $decoder, callable $readItem): array
    {
        $count = $decoder->readInt32();
        if ($count > $decoder->getRemainingLength()) {
            throw new EncodingException("Array of {$count} elements is longer than the data.");
        }

        $items = [];
        for ($i = 0; $i < $count; $i++) {
            $items[] = $readItem();
        }

        return $items;
    }

    private function writeArray(BinaryEncoder $encoder, array $items, callable $writeItem): void
    {
        $encoder->writeInt32(count($items));
        foreach ($items as $item) {
            $writeItem($item);
        }
    }
}
