<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MachineVision\Types\ConfigurationDataType;

/**
 * Codec for the ConfigurationDataType structured data type.
 *
 * @generated
 */
class ConfigurationDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ConfigurationDataType
     */
    public function decode(BinaryDecoder $decoder): ConfigurationDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3) !== 0) {
            throw new EncodingException(sprintf('ConfigurationDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new ConfigurationDataType(
            ($mask & 0x1) !== 0 ? $decoder->readBoolean() : null,
            ($mask & 0x2) !== 0 ? (new ConfigurationIdDataTypeCodec())->decode($decoder) : null,
            (new ConfigurationIdDataTypeCodec())->decode($decoder),
            $decoder->readDateTime(),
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
        $mask |= $value->HasTransferableDataOnFile !== null ? 0x1 : 0;
        $mask |= $value->ExternalId !== null ? 0x2 : 0;
        $encoder->writeUInt32($mask);
        if ($value->HasTransferableDataOnFile !== null) {
            $encoder->writeBoolean($value->HasTransferableDataOnFile);
        }
        if ($value->ExternalId !== null) {
            (new ConfigurationIdDataTypeCodec())->encode($encoder, $value->ExternalId);
        }
        (new ConfigurationIdDataTypeCodec())->encode($encoder, $value->InternalId);
        $encoder->writeDateTime($value->LastModified);
    }
}
