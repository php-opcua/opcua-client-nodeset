<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Onboarding\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Onboarding\Types\DeviceIdentityTicketType;

/**
 * Codec for the DeviceIdentityTicketType structured data type.
 *
 * @generated
 */
class DeviceIdentityTicketTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return DeviceIdentityTicketType
     */
    public function decode(BinaryDecoder $decoder): DeviceIdentityTicketType
    {
        return new DeviceIdentityTicketType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readDateTime(),
            $this->readArray($decoder, fn () => (new CertificateAuthorityTypeCodec())->decode($decoder)),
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
        $encoder->writeString($value->ManufacturerName);
        $encoder->writeString($value->ModelName);
        $encoder->writeString($value->ModelVersion);
        $encoder->writeString($value->HardwareRevision);
        $encoder->writeString($value->SoftwareRevision);
        $encoder->writeString($value->SerialNumber);
        $encoder->writeDateTime($value->ManufactureDate);
        $this->writeArray($encoder, $value->Authorities, fn ($item) => (new CertificateAuthorityTypeCodec())->encode($encoder, $item));
        $encoder->writeString($value->ProductInstanceUri);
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
