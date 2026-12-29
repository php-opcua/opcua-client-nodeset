<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\TMC\Enums;
use PhpOpcua\Nodeset\TMC\Types\DataDefinitionType;

/**
 * Codec for the DataDefinitionType structured data type.
 *
 * @generated
 */
class DataDefinitionTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return DataDefinitionType
     */
    public function decode(BinaryDecoder $decoder): DataDefinitionType
    {
        return new DataDefinitionType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readLocalizedText(),
            (new EUInformationCodec())->decode($decoder),
            $decoder->readString(),
            Enums\ParameterDependencyEnumeration::tryFrom($raw = $decoder->readInt32()) ?? $raw,
            $decoder->readString(),
            $decoder->readBoolean(),
            (new RangeCodec())->decode($decoder),
            (new RangeCodec())->decode($decoder),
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
        $encoder->writeString($value->MES_ID);
        $encoder->writeLocalizedText($value->Description);
        (new EUInformationCodec())->encode($encoder, $value->EngineeringUnits);
        $encoder->writeString($value->DisplayFormat);
        $encoder->writeInt32($value->Dependency instanceof Enums\ParameterDependencyEnumeration ? $value->Dependency->value : $value->Dependency);
        $encoder->writeString($value->DataType);
        $encoder->writeBoolean($value->UserSubset);
        (new RangeCodec())->encode($encoder, $value->ControlRange);
        (new RangeCodec())->encode($encoder, $value->AlarmRange);
    }
}
