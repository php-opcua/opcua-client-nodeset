<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\I4AAS\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\I4AAS\Enums;
use PhpOpcua\Nodeset\I4AAS\Types\AASKeyDataType;

/**
 * Codec for the AASKeyDataType structured data type.
 *
 * @generated
 */
class AASKeyDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return AASKeyDataType
     */
    public function decode(BinaryDecoder $decoder): AASKeyDataType
    {
        return new AASKeyDataType(
            Enums\AASKeyElementsDataType::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            $decoder->readBoolean(),
            $decoder->readString(),
            Enums\AASKeyTypeDataType::tryFrom($raw = $decoder->readInt32()) ?? $raw,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeInt32($value->Type instanceof Enums\AASKeyElementsDataType ? $value->Type->value : $value->Type);
        $encoder->writeBoolean($value->Local);
        $encoder->writeString($value->Value);
        $encoder->writeInt32($value->IdType instanceof Enums\AASKeyTypeDataType ? $value->IdType->value : $value->IdType);
    }
}
