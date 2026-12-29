<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Enums;
use PhpOpcua\Nodeset\BACnet\Types\BACnetDeviceObjectPropertyReference;

/**
 * Codec for the BACnetDeviceObjectPropertyReference structured data type.
 *
 * @generated
 */
class BACnetDeviceObjectPropertyReferenceCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetDeviceObjectPropertyReference
     */
    public function decode(BinaryDecoder $decoder): BACnetDeviceObjectPropertyReference
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x7) !== 0) {
            throw new EncodingException(sprintf('BACnetDeviceObjectPropertyReference: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new BACnetDeviceObjectPropertyReference(
            $decoder->readUInt32(),
            ($mask & 0x1) !== 0 ? Enums\BACnetPropertyIdentifier::tryFrom($raw = $decoder->readInt32()) ?? $raw : null,
            ($mask & 0x2) !== 0 ? $decoder->readUInt32() : null,
            ($mask & 0x4) !== 0 ? $decoder->readUInt32() : null,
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
        $mask |= $value->PropertyIdentifier !== null ? 0x1 : 0;
        $mask |= $value->PropertyArrayIndex !== null ? 0x2 : 0;
        $mask |= $value->DeviceIdentifier !== null ? 0x4 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeUInt32($value->ObjectIdentifier);
        if ($value->PropertyIdentifier !== null) {
            $encoder->writeInt32($value->PropertyIdentifier instanceof Enums\BACnetPropertyIdentifier ? $value->PropertyIdentifier->value : $value->PropertyIdentifier);
        }
        if ($value->PropertyArrayIndex !== null) {
            $encoder->writeUInt32($value->PropertyArrayIndex);
        }
        if ($value->DeviceIdentifier !== null) {
            $encoder->writeUInt32($value->DeviceIdentifier);
        }
    }
}
