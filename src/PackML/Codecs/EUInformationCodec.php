<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\PackML\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\PackML\Types\EUInformation;

/**
 * Codec for the EUInformation structured data type.
 *
 * @generated
 */
class EUInformationCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return EUInformation
     */
    public function decode(BinaryDecoder $decoder): EUInformation
    {
        return new EUInformation(
            $decoder->readString(),
            $decoder->readInt32(),
            $decoder->readLocalizedText(),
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
        $encoder->writeString($value->NamespaceUri);
        $encoder->writeInt32($value->UnitId);
        $encoder->writeLocalizedText($value->DisplayName);
        $encoder->writeLocalizedText($value->Description);
    }
}
