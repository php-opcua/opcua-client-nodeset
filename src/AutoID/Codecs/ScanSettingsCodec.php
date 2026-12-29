<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\AutoID\Enums;
use PhpOpcua\Nodeset\AutoID\Types\ScanSettings;

/**
 * Codec for the ScanSettings structured data type.
 *
 * @generated
 */
class ScanSettingsCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ScanSettings
     */
    public function decode(BinaryDecoder $decoder): ScanSettings
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('ScanSettings: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new ScanSettings(
            $decoder->readDouble(),
            $decoder->readInt32(),
            $decoder->readBoolean(),
            ($mask & 0x1) !== 0 ? Enums\LocationTypeEnumeration::tryFrom($raw = $decoder->readInt32()) ?? $raw : null,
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
        $mask |= $value->LocationType !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeDouble($value->Duration);
        $encoder->writeInt32($value->Cycles);
        $encoder->writeBoolean($value->DataAvailable);
        if ($value->LocationType !== null) {
            $encoder->writeInt32($value->LocationType instanceof Enums\LocationTypeEnumeration ? $value->LocationType->value : $value->LocationType);
        }
    }
}
