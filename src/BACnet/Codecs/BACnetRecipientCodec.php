<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetRecipient;

/**
 * Codec for the BACnetRecipient structured data type.
 *
 * @generated
 */
class BACnetRecipientCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetRecipient
     */
    public function decode(BinaryDecoder $decoder): BACnetRecipient
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetRecipient(SwitchField: 0),
            1 => new BACnetRecipient(Device: $decoder->readUInt32(), SwitchField: 1),
            2 => new BACnetRecipient(Address: (new BACnetAddressCodec())->decode($decoder), SwitchField: 2),
            default => throw new EncodingException("BACnetRecipient: unknown union field {$switchField}."),
        };
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $switchField = $value->SwitchField ?? match (true) {
            $value->Device !== null => 1,
            $value->Address !== null => 2,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => $encoder->writeUInt32($value->Device),
            2 => (new BACnetAddressCodec())->encode($encoder, $value->Address),
            default => throw new EncodingException("BACnetRecipient: unknown union field {$switchField}."),
        };
    }
}
