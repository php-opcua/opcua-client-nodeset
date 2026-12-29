<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MachineVision\Enums;
use PhpOpcua\Nodeset\MachineVision\Types\SystemStateDescriptionDataType;

/**
 * Codec for the SystemStateDescriptionDataType structured data type.
 *
 * @generated
 */
class SystemStateDescriptionDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return SystemStateDescriptionDataType
     */
    public function decode(BinaryDecoder $decoder): SystemStateDescriptionDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('SystemStateDescriptionDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new SystemStateDescriptionDataType(
            Enums\SystemStateDataType::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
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
        $mask |= $value->StateDescription !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeInt32($value->State instanceof Enums\SystemStateDataType ? $value->State->value : $value->State);
        if ($value->StateDescription !== null) {
            $encoder->writeString($value->StateDescription);
        }
    }
}
