<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scales\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Scales\Types\RecipeThresholdType;

/**
 * Codec for the RecipeThresholdType structured data type.
 *
 * @generated
 */
class RecipeThresholdTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RecipeThresholdType
     */
    public function decode(BinaryDecoder $decoder): RecipeThresholdType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1) !== 0) {
            throw new EncodingException(sprintf('RecipeThresholdType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new RecipeThresholdType(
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
        $mask |= $value->ThresholdNodeId !== null ? 0x1 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeUInt32($value->ThresholdId);
        if ($value->ThresholdNodeId !== null) {
            $encoder->writeNodeId($value->ThresholdNodeId);
        }
        $encoder->writeLocalizedText($value->ThresholdName);
    }
}
