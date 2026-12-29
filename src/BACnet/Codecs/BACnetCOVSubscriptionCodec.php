<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetCOVSubscription;

/**
 * Codec for the BACnetCOVSubscription structured data type.
 *
 * @generated
 */
class BACnetCOVSubscriptionCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetCOVSubscription
     */
    public function decode(BinaryDecoder $decoder): BACnetCOVSubscription
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('BACnetCOVSubscription: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new BACnetCOVSubscription(
            (new BACnetRecipientProcessCodec())->decode($decoder),
            (new BACnetDeviceObjectPropertyReferenceCodec())->decode($decoder),
            $decoder->readBoolean(),
            $decoder->readUInt32(),
            ($mask & 0x1) !== 0 ? $decoder->readFloat() : null,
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
        $mask |= $value->CovIncrement !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        (new BACnetRecipientProcessCodec())->encode($encoder, $value->Recipient);
        (new BACnetDeviceObjectPropertyReferenceCodec())->encode($encoder, $value->MonitoredPropertyReference);
        $encoder->writeBoolean($value->IssueConfirmedNotifications);
        $encoder->writeUInt32($value->TimeRemaining);
        if ($value->CovIncrement !== null) {
            $encoder->writeFloat($value->CovIncrement);
        }
    }
}
