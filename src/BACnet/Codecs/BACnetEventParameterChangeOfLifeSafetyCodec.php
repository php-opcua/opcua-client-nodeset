<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\BACnet\Enums;
use PhpOpcua\Nodeset\BACnet\Types\BACnetEventParameterChangeOfLifeSafety;

/**
 * Codec for the BACnetEventParameterChangeOfLifeSafety structured data type.
 *
 * @generated
 */
class BACnetEventParameterChangeOfLifeSafetyCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return BACnetEventParameterChangeOfLifeSafety
     */
    public function decode(BinaryDecoder $decoder): BACnetEventParameterChangeOfLifeSafety
    {
        return new BACnetEventParameterChangeOfLifeSafety(
            Enums\BACnetLifeSafetyState::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetLifeSafetyMode::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\BACnetLifeSafetyOperation::tryFrom($raw = $decoder->readInt32()) ?? $raw,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeInt32($value->NewState instanceof Enums\BACnetLifeSafetyState ? $value->NewState->value : $value->NewState);
        $encoder->writeInt32($value->NewMode instanceof Enums\BACnetLifeSafetyMode ? $value->NewMode->value : $value->NewMode);
        $encoder->writeInt32($value->OperationExtended instanceof Enums\BACnetLifeSafetyOperation ? $value->OperationExtended->value : $value->OperationExtended);
    }
}
