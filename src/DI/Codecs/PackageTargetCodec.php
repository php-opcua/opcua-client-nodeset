<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\DI\Types\PackageTarget;

/**
 * Codec for the PackageTarget structured data type.
 *
 * @generated
 */
class PackageTargetCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return PackageTarget
     */
    public function decode(BinaryDecoder $decoder): PackageTarget
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x7FF) !== 0) {
            throw new EncodingException(sprintf('PackageTarget: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new PackageTarget(
            ($mask & 0x1) !== 0 ? $decoder->readNodeId() : null,
            ($mask & 0x2) !== 0 ? $decoder->readNodeId() : null,
            ($mask & 0x4) !== 0 ? $decoder->readString() : null,
            ($mask & 0x8) !== 0 ? $decoder->readString() : null,
            ($mask & 0x10) !== 0 ? $decoder->readString() : null,
            ($mask & 0x20) !== 0 ? $decoder->readString() : null,
            ($mask & 0x40) !== 0 ? $decoder->readString() : null,
            ($mask & 0x80) !== 0 ? $this->readArray($decoder, fn () => (new FxPathElementCodec())->decode($decoder)) : null,
            ($mask & 0x100) !== 0 ? $this->readArray($decoder, fn () => (new FxPathElementCodec())->decode($decoder)) : null,
            ($mask & 0x200) !== 0 ? $this->readArray($decoder, fn () => (new RelativePathElementCodec())->decode($decoder)) : null,
            ($mask & 0x400) !== 0 ? $decoder->readString() : null,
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
        $mask |= $value->TargetType !== null ? 0x1 : 0;
        $mask |= $value->TargetNode !== null ? 0x2 : 0;
        $mask |= $value->ProductInstanceUri !== null ? 0x4 : 0;
        $mask |= $value->AssetId !== null ? 0x8 : 0;
        $mask |= $value->ManufacturerUri !== null ? 0x10 : 0;
        $mask |= $value->ProductCode !== null ? 0x20 : 0;
        $mask |= $value->SerialNumber !== null ? 0x40 : 0;
        $mask |= $value->FxPath !== null ? 0x80 : 0;
        $mask |= $value->FxScope !== null ? 0x100 : 0;
        $mask |= $value->BrowsePath !== null ? 0x200 : 0;
        $mask |= $value->TargetServer !== null ? 0x400 : 0;
        $encoder->writeUInt32($mask);
        if ($value->TargetType !== null) {
            $encoder->writeNodeId($value->TargetType);
        }
        if ($value->TargetNode !== null) {
            $encoder->writeNodeId($value->TargetNode);
        }
        if ($value->ProductInstanceUri !== null) {
            $encoder->writeString($value->ProductInstanceUri);
        }
        if ($value->AssetId !== null) {
            $encoder->writeString($value->AssetId);
        }
        if ($value->ManufacturerUri !== null) {
            $encoder->writeString($value->ManufacturerUri);
        }
        if ($value->ProductCode !== null) {
            $encoder->writeString($value->ProductCode);
        }
        if ($value->SerialNumber !== null) {
            $encoder->writeString($value->SerialNumber);
        }
        if ($value->FxPath !== null) {
            $this->writeArray($encoder, $value->FxPath, fn ($item) => (new FxPathElementCodec())->encode($encoder, $item));
        }
        if ($value->FxScope !== null) {
            $this->writeArray($encoder, $value->FxScope, fn ($item) => (new FxPathElementCodec())->encode($encoder, $item));
        }
        if ($value->BrowsePath !== null) {
            $this->writeArray($encoder, $value->BrowsePath, fn ($item) => (new RelativePathElementCodec())->encode($encoder, $item));
        }
        if ($value->TargetServer !== null) {
            $encoder->writeString($value->TargetServer);
        }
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
