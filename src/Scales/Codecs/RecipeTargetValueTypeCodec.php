<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scales\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Scales\Types\RecipeTargetValueType;

/**
 * Codec for the RecipeTargetValueType structured data type.
 *
 * @generated
 */
class RecipeTargetValueTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RecipeTargetValueType
     */
    public function decode(BinaryDecoder $decoder): RecipeTargetValueType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('RecipeTargetValueType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RecipeTargetValueType(
            $decoder->readUInt32(),
            ($mask & 0x1) !== 0 ? $decoder->readNodeId() : null,
            $decoder->readLocalizedText(),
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
        $mask |= $value->TargetValueNodeId !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeUInt32($value->TargetValueId);
        if ($value->TargetValueNodeId !== null) {
            $encoder->writeNodeId($value->TargetValueNodeId);
        }
        $encoder->writeLocalizedText($value->TargetValueName);
    }
}
