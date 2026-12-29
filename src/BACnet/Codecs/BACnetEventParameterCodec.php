<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\BACnet\Types\BACnetEventParameter;

/**
 * Codec for the BACnetEventParameter structured data type.
 *
 * @generated
 */
class BACnetEventParameterCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetEventParameter
     */
    public function decode(BinaryDecoder $decoder): BACnetEventParameter
    {
        $switchField = $decoder->readUInt32();

        return match ($switchField) {
            0 => new BACnetEventParameter(SwitchField: 0),
            1 => new BACnetEventParameter(Change_of_bitstring: (new BACnetEventParameterChangeOfBitstringCodec())->decode($decoder), SwitchField: 1),
            2 => new BACnetEventParameter(Change_of_state: (new BACnetEventParameterChangeOfStateCodec())->decode($decoder), SwitchField: 2),
            3 => new BACnetEventParameter(Change_of_value: (new BACnetEventParameterChangeOfValueCodec())->decode($decoder), SwitchField: 3),
            4 => new BACnetEventParameter(Command_failure: (new BACnetEventParameterCommandFailureCodec())->decode($decoder), SwitchField: 4),
            5 => new BACnetEventParameter(Floating_limit: (new BACnetEventParameterFloatingLimitCodec())->decode($decoder), SwitchField: 5),
            6 => new BACnetEventParameter(Out_of_range: (new BACnetEventParameterOutOfRangeCodec())->decode($decoder), SwitchField: 6),
            7 => new BACnetEventParameter(Extended: (new BACnetEventFaultParameterExtendedCodec())->decode($decoder), SwitchField: 7),
            8 => new BACnetEventParameter(Buffer_ready: (new BACnetEventParameterBufferReadyCodec())->decode($decoder), SwitchField: 8),
            9 => new BACnetEventParameter(Unsigned_range: (new BACnetEventParameterUnsignedRangeCodec())->decode($decoder), SwitchField: 9),
            10 => new BACnetEventParameter(Double_out_of_range: (new BACnetEventParameterDoubleOutOfRangeCodec())->decode($decoder), SwitchField: 10),
            11 => new BACnetEventParameter(Signed_out_of_range: (new BACnetEventParameterSignedOutOfRangeCodec())->decode($decoder), SwitchField: 11),
            12 => new BACnetEventParameter(Unsigned_out_of_range: (new BACnetEventParameterUnsignedOutOfRangeCodec())->decode($decoder), SwitchField: 12),
            13 => new BACnetEventParameter(Change_of_characterstring: (new BACnetEventParameterChangeOfCharacterStringCodec())->decode($decoder), SwitchField: 13),
            14 => new BACnetEventParameter(Change_of_life_safety: (new BACnetEventParameterChangeOfLifeSafetyCodec())->decode($decoder), SwitchField: 14),
            default => throw new EncodingException("BACnetEventParameter: unknown union field {$switchField}."),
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
            $value->Change_of_bitstring !== null => 1,
            $value->Change_of_state !== null => 2,
            $value->Change_of_value !== null => 3,
            $value->Command_failure !== null => 4,
            $value->Floating_limit !== null => 5,
            $value->Out_of_range !== null => 6,
            $value->Extended !== null => 7,
            $value->Buffer_ready !== null => 8,
            $value->Unsigned_range !== null => 9,
            $value->Double_out_of_range !== null => 10,
            $value->Signed_out_of_range !== null => 11,
            $value->Unsigned_out_of_range !== null => 12,
            $value->Change_of_characterstring !== null => 13,
            $value->Change_of_life_safety !== null => 14,
            default => 0,
        };
        $encoder->writeUInt32($switchField);
        match ($switchField) {
            0 => null,
            1 => (new BACnetEventParameterChangeOfBitstringCodec())->encode($encoder, $value->Change_of_bitstring),
            2 => (new BACnetEventParameterChangeOfStateCodec())->encode($encoder, $value->Change_of_state),
            3 => (new BACnetEventParameterChangeOfValueCodec())->encode($encoder, $value->Change_of_value),
            4 => (new BACnetEventParameterCommandFailureCodec())->encode($encoder, $value->Command_failure),
            5 => (new BACnetEventParameterFloatingLimitCodec())->encode($encoder, $value->Floating_limit),
            6 => (new BACnetEventParameterOutOfRangeCodec())->encode($encoder, $value->Out_of_range),
            7 => (new BACnetEventFaultParameterExtendedCodec())->encode($encoder, $value->Extended),
            8 => (new BACnetEventParameterBufferReadyCodec())->encode($encoder, $value->Buffer_ready),
            9 => (new BACnetEventParameterUnsignedRangeCodec())->encode($encoder, $value->Unsigned_range),
            10 => (new BACnetEventParameterDoubleOutOfRangeCodec())->encode($encoder, $value->Double_out_of_range),
            11 => (new BACnetEventParameterSignedOutOfRangeCodec())->encode($encoder, $value->Signed_out_of_range),
            12 => (new BACnetEventParameterUnsignedOutOfRangeCodec())->encode($encoder, $value->Unsigned_out_of_range),
            13 => (new BACnetEventParameterChangeOfCharacterStringCodec())->encode($encoder, $value->Change_of_characterstring),
            14 => (new BACnetEventParameterChangeOfLifeSafetyCodec())->encode($encoder, $value->Change_of_life_safety),
            default => throw new EncodingException("BACnetEventParameter: unknown union field {$switchField}."),
        };
    }
}
