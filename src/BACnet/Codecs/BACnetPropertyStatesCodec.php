<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Enums;
use PhpOpcua\Nodeset\BACnet\Types\BACnetPropertyStates;

/**
 * Codec for the BACnetPropertyStates structured data type.
 *
 * @generated
 */
class BACnetPropertyStatesCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetPropertyStates
     */
    public function decode(BinaryDecoder $decoder): BACnetPropertyStates
    {
        return new BACnetPropertyStates(
            $decoder->readBoolean(),
            Enums\BACnetBinaryPV::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetEventEnumType::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetPolarity::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetProgramRequest::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetProgramStates::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetProgramError::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetReliability::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetEventState::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetDeviceStatus::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            (new EUInformationCodec())->decode($decoder),
            $decoder->readUInt32(),
            Enums\BACnetLifeSafetyMode::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetLifeSafetyState::tryFrom($raw = $decoder->readInt32()) ?? $raw,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeBoolean($value->BooleanValue);
        $encoder->writeInt32($value->BinaryValue instanceof Enums\BACnetBinaryPV ? $value->BinaryValue->value : $value->BinaryValue);
        $encoder->writeInt32($value->EventType instanceof Enums\BACnetEventEnumType ? $value->EventType->value : $value->EventType);
        $encoder->writeInt32($value->Polarity instanceof Enums\BACnetPolarity ? $value->Polarity->value : $value->Polarity);
        $encoder->writeInt32($value->ProgramChange instanceof Enums\BACnetProgramRequest ? $value->ProgramChange->value : $value->ProgramChange);
        $encoder->writeInt32($value->ProgramState instanceof Enums\BACnetProgramStates ? $value->ProgramState->value : $value->ProgramState);
        $encoder->writeInt32($value->ProgramError instanceof Enums\BACnetProgramError ? $value->ProgramError->value : $value->ProgramError);
        $encoder->writeInt32($value->Reliability instanceof Enums\BACnetReliability ? $value->Reliability->value : $value->Reliability);
        $encoder->writeInt32($value->State instanceof Enums\BACnetEventState ? $value->State->value : $value->State);
        $encoder->writeInt32($value->SystemStatus instanceof Enums\BACnetDeviceStatus ? $value->SystemStatus->value : $value->SystemStatus);
        (new EUInformationCodec())->encode($encoder, $value->Units);
        $encoder->writeUInt32($value->UnsignedValue);
        $encoder->writeInt32($value->LifeSafetyMode instanceof Enums\BACnetLifeSafetyMode ? $value->LifeSafetyMode->value : $value->LifeSafetyMode);
        $encoder->writeInt32($value->LifeSafetyState instanceof Enums\BACnetLifeSafetyState ? $value->LifeSafetyState->value : $value->LifeSafetyState);
    }
}
