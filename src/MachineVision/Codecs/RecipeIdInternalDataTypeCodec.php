<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MachineVision\Types\RecipeIdInternalDataType;

/**
 * Codec for the RecipeIdInternalDataType structured data type.
 *
 * @generated
 */
class RecipeIdInternalDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RecipeIdInternalDataType
     */
    public function decode(BinaryDecoder $decoder): RecipeIdInternalDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0xF) !== 0) {
            throw new EncodingException(sprintf('RecipeIdInternalDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RecipeIdInternalDataType(
            $decoder->readString(),
            ($mask & 0x1) !== 0 ? $decoder->readString() : null,
            ($mask & 0x2) !== 0 ? $decoder->readByteString() : null,
            ($mask & 0x4) !== 0 ? $decoder->readString() : null,
            ($mask & 0x8) !== 0 ? $decoder->readLocalizedText() : null,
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
        $mask |= $value->Version !== null ? 0x1 : 0;
        $mask |= $value->Hash !== null ? 0x2 : 0;
        $mask |= $value->HashAlgorithm !== null ? 0x4 : 0;
        $mask |= $value->Description !== null ? 0x8 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeString($value->Id);
        if ($value->Version !== null) {
            $encoder->writeString($value->Version);
        }
        if ($value->Hash !== null) {
            $encoder->writeByteString($value->Hash);
        }
        if ($value->HashAlgorithm !== null) {
            $encoder->writeString($value->HashAlgorithm);
        }
        if ($value->Description !== null) {
            $encoder->writeLocalizedText($value->Description);
        }
    }
}
