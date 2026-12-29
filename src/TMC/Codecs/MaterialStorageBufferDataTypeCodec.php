<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\TMC\Enums;
use PhpOpcua\Nodeset\TMC\Types\MaterialStorageBufferDataType;

/**
 * Codec for the MaterialStorageBufferDataType structured data type.
 *
 * @generated
 */
class MaterialStorageBufferDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return MaterialStorageBufferDataType
     */
    public function decode(BinaryDecoder $decoder): MaterialStorageBufferDataType
    {
        return new MaterialStorageBufferDataType(
            $decoder->readString(),
            (new MaterialDefinitionTypeCodec())->decode($decoder),
            (new EUInformationCodec())->decode($decoder),
            $decoder->readDouble(),
            Enums\StorageLogicEnumeration::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            Enums\StorageMixingLogicEnumeration::tryFrom($raw = $decoder->readInt32()) ?? $raw,
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeString($value->ID);
        (new MaterialDefinitionTypeCodec())->encode($encoder, $value->StoredMaterial);
        (new EUInformationCodec())->encode($encoder, $value->EngineeringUnits);
        $encoder->writeDouble($value->TotalStorageCapacity);
        $encoder->writeInt32($value->StorageLogic instanceof Enums\StorageLogicEnumeration ? $value->StorageLogic->value : $value->StorageLogic);
        $encoder->writeInt32($value->MixingLogic instanceof Enums\StorageMixingLogicEnumeration ? $value->MixingLogic->value : $value->MixingLogic);
    }
}
