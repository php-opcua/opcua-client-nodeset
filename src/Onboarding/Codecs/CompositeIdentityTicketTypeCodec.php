<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Onboarding\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Onboarding\Types\CompositeIdentityTicketType;

/**
 * Codec for the CompositeIdentityTicketType structured data type.
 *
 * @generated
 */
class CompositeIdentityTicketTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return CompositeIdentityTicketType
     */
    public function decode(BinaryDecoder $decoder): CompositeIdentityTicketType
    {
        return new CompositeIdentityTicketType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readDateTime(),
            $this->readArray($decoder, fn () => (new CertificateAuthorityTypeCodec())->decode($decoder)),
            $decoder->readString(),
            $this->readArray($decoder, fn () => $decoder->readString()),
            $this->readArray($decoder, fn () => $decoder->readString()),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeString($value->ManufacturerName);
        $encoder->writeString($value->ModelName);
        $encoder->writeString($value->ModelVersion);
        $encoder->writeString($value->HardwareRevision);
        $encoder->writeString($value->SoftwareRevision);
        $encoder->writeString($value->SerialNumber);
        $encoder->writeDateTime($value->ManufactureDate);
        $this->writeArray($encoder, $value->Authorities, fn ($item) => (new CertificateAuthorityTypeCodec())->encode($encoder, $item));
        $encoder->writeString($value->CompositeInstanceUri);
        $this->writeArray($encoder, $value->Devices, fn ($item) => $encoder->writeString($item));
        $this->writeArray($encoder, $value->Composites, fn ($item) => $encoder->writeString($item));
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
