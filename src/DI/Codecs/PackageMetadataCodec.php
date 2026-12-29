<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\DI\Enums;
use PhpOpcua\Nodeset\DI\Types\PackageMetadata;

/**
 * Codec for the PackageMetadata structured data type.
 *
 * @generated
 */
class PackageMetadataCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return PackageMetadata
     */
    public function decode(BinaryDecoder $decoder): PackageMetadata
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x7FF) !== 0) {
            throw new EncodingException(sprintf('PackageMetadata: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new PackageMetadata(
            $decoder->readString(),
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            Enums\PackageType::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            ($mask & 0x2) !== 0 ? $decoder->readString() : null,
            ($mask & 0x4) !== 0 ? $decoder->readBoolean() : null,
            ($mask & 0x8) !== 0 ? $decoder->readString() : null,
            ($mask & 0x10) !== 0 ? $decoder->readDateTime() : null,
            ($mask & 0x20) !== 0 ? $decoder->readString() : null,
            ($mask & 0x40) !== 0 ? $decoder->readString() : null,
            ($mask & 0x80) !== 0 ? $this->readArray($decoder, fn () => (new UpdateTargetCodec())->decode($decoder)) : null,
            ($mask & 0x100) !== 0 ? $this->readArray($decoder, fn () => (new FileDescriptorCodec())->decode($decoder)) : null,
            ($mask & 0x200) !== 0 ? $this->readArray($decoder, fn () => (new CompatibilityOptionCodec())->decode($decoder)) : null,
            ($mask & 0x400) !== 0 ? $this->readArray($decoder, fn () => (new AssignmentCodec())->decode($decoder)) : null,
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
        $mask |= $value->Description !== null ? 0x1 : 0;
        $mask |= $value->SoftwareSubClass !== null ? 0x2 : 0;
        $mask |= $value->DeployCompletePackage !== null ? 0x4 : 0;
        $mask |= $value->SoftwareRevision !== null ? 0x8 : 0;
        $mask |= $value->ReleaseDate !== null ? 0x10 : 0;
        $mask |= $value->TargetManufacturerUri !== null ? 0x20 : 0;
        $mask |= $value->TargetManufacturer !== null ? 0x40 : 0;
        $mask |= $value->UpdateTargets !== null ? 0x80 : 0;
        $mask |= $value->Files !== null ? 0x100 : 0;
        $mask |= $value->Compatibilities !== null ? 0x200 : 0;
        $mask |= $value->Assignments !== null ? 0x400 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->Name);
        if ($value->Description !== null) {
            $encoder->writeString($value->Description);
        }
        $encoder->writeString($value->ManufacturerUri);
        $encoder->writeString($value->Manufacturer);
        $encoder->writeString($value->PackageRevision);
        $encoder->writeInt32($value->PackageType instanceof Enums\PackageType ? $value->PackageType->value : $value->PackageType);
        if ($value->SoftwareSubClass !== null) {
            $encoder->writeString($value->SoftwareSubClass);
        }
        if ($value->DeployCompletePackage !== null) {
            $encoder->writeBoolean($value->DeployCompletePackage);
        }
        if ($value->SoftwareRevision !== null) {
            $encoder->writeString($value->SoftwareRevision);
        }
        if ($value->ReleaseDate !== null) {
            $encoder->writeDateTime($value->ReleaseDate);
        }
        if ($value->TargetManufacturerUri !== null) {
            $encoder->writeString($value->TargetManufacturerUri);
        }
        if ($value->TargetManufacturer !== null) {
            $encoder->writeString($value->TargetManufacturer);
        }
        if ($value->UpdateTargets !== null) {
            $this->writeArray($encoder, $value->UpdateTargets, fn ($item) => (new UpdateTargetCodec())->encode($encoder, $item));
        }
        if ($value->Files !== null) {
            $this->writeArray($encoder, $value->Files, fn ($item) => (new FileDescriptorCodec())->encode($encoder, $item));
        }
        if ($value->Compatibilities !== null) {
            $this->writeArray($encoder, $value->Compatibilities, fn ($item) => (new CompatibilityOptionCodec())->encode($encoder, $item));
        }
        if ($value->Assignments !== null) {
            $this->writeArray($encoder, $value->Assignments, fn ($item) => (new AssignmentCodec())->encode($encoder, $item));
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
