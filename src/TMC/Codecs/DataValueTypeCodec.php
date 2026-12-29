<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\TMC\Types\DataValueType;

/**
 * Codec for the DataValueType structured data type.
 *
 * @generated
 */
class DataValueTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return DataValueType
     */
    public function decode(BinaryDecoder $decoder): DataValueType
    {
        return new DataValueType(
            $decoder->readString(),
            $decoder->readString(),
            $decoder->readLocalizedText(),
            $decoder->readVariant(),
            (new EUInformationCodec())->decode($decoder),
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
        $encoder->writeVariant($value->Value);
        (new EUInformationCodec())->encode($encoder, $value->EngineeringUnits);
    }
}
