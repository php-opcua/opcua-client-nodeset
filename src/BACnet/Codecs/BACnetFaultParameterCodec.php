<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetFaultParameter;

/**
 * Codec for the BACnetFaultParameter structured data type.
 *
 * @generated
 */
class BACnetFaultParameterCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetFaultParameter
     */
    public function decode(BinaryDecoder $decoder): BACnetFaultParameter
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetFaultParameter(SwitchField: 0),
            1 => new BACnetFaultParameter(Fault_characterstring: (new BACnetFaultParameterFaultCharacterstringCodec())->decode($decoder), SwitchField: 1),
            2 => new BACnetFaultParameter(Fault_life_safety: (new BACnetFaultParameterFaultLifeSafetyCodec())->decode($decoder), SwitchField: 2),
            3 => new BACnetFaultParameter(Fault_state: (new BACnetFaultParameterFaultStateCodec())->decode($decoder), SwitchField: 3),
            4 => new BACnetFaultParameter(Fault_status_flags: (new BACnetFaultParameterFaultStatusFlagsCodec())->decode($decoder), SwitchField: 4),
            5 => new BACnetFaultParameter(Fault_extended: (new BACnetEventFaultParameterExtendedCodec())->decode($decoder), SwitchField: 5),
            default => throw new EncodingException("BACnetFaultParameter: unknown union field {$switchField}."),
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
            $value->Fault_characterstring !== null => 1,
            $value->Fault_life_safety !== null => 2,
            $value->Fault_state !== null => 3,
            $value->Fault_status_flags !== null => 4,
            $value->Fault_extended !== null => 5,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => (new BACnetFaultParameterFaultCharacterstringCodec())->encode($encoder, $value->Fault_characterstring),
            2 => (new BACnetFaultParameterFaultLifeSafetyCodec())->encode($encoder, $value->Fault_life_safety),
            3 => (new BACnetFaultParameterFaultStateCodec())->encode($encoder, $value->Fault_state),
            4 => (new BACnetFaultParameterFaultStatusFlagsCodec())->encode($encoder, $value->Fault_status_flags),
            5 => (new BACnetEventFaultParameterExtendedCodec())->encode($encoder, $value->Fault_extended),
            default => throw new EncodingException("BACnetFaultParameter: unknown union field {$switchField}."),
        };
    }
}
