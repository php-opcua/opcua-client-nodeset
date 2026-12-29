<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Types\BACnetDestination;

/**
 * Codec for the BACnetDestination structured data type.
 *
 * @generated
 */
class BACnetDestinationCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetDestination
     */
    public function decode(BinaryDecoder $decoder): BACnetDestination
    {
        return new BACnetDestination(
            (new BACnetDaysOfWeekCodec())->decode($decoder),
            (new BACnetTimeCodec())->decode($decoder),
            (new BACnetTimeCodec())->decode($decoder),
            (new BACnetRecipientCodec())->decode($decoder),
            $decoder->readUInt32(),
            $decoder->readBoolean(),
            (new BACnetEventTransitionBitsCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new BACnetDaysOfWeekCodec())->encode($encoder, $value->ValidDays);
        (new BACnetTimeCodec())->encode($encoder, $value->FromTime);
        (new BACnetTimeCodec())->encode($encoder, $value->ToTime);
        (new BACnetRecipientCodec())->encode($encoder, $value->Recipient);
        $encoder->writeUInt32($value->ProcessIdentifier);
        $encoder->writeBoolean($value->IssueConfirmedNotifications);
        (new BACnetEventTransitionBitsCodec())->encode($encoder, $value->Transitions);
    }
}
