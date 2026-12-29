<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\Pumps\Types\PhysicalAddressDataType;

/**
 * Codec for the PhysicalAddressDataType structured data type.
 *
 * @generated
 */
class PhysicalAddressDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return PhysicalAddressDataType
     */
    public function decode(BinaryDecoder $decoder): PhysicalAddressDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3F) !== 0) {
            throw new EncodingException(sprintf('PhysicalAddressDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new PhysicalAddressDataType(
            ($mask & 0x1) !== 0 ? $decoder->readLocalizedText() : null,
            ($mask & 0x2) !== 0 ? $decoder->readLocalizedText() : null,
            ($mask & 0x4) !== 0 ? $decoder->readLocalizedText() : null,
            ($mask & 0x8) !== 0 ? $decoder->readLocalizedText() : null,
            ($mask & 0x10) !== 0 ? $decoder->readLocalizedText() : null,
            ($mask & 0x20) !== 0 ? $decoder->readLocalizedText() : null,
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
        $mask |= $value->Street !== null ? 0x1 : 0;
        $mask |= $value->Number !== null ? 0x2 : 0;
        $mask |= $value->City !== null ? 0x4 : 0;
        $mask |= $value->PostalCode !== null ? 0x8 : 0;
        $mask |= $value->State !== null ? 0x10 : 0;
        $mask |= $value->Country !== null ? 0x20 : 0;
        $encoder->writeUInt32($mask);
        if ($value->Street !== null) {
            $encoder->writeLocalizedText($value->Street);
        }
        if ($value->Number !== null) {
            $encoder->writeLocalizedText($value->Number);
        }
        if ($value->City !== null) {
            $encoder->writeLocalizedText($value->City);
        }
        if ($value->PostalCode !== null) {
            $encoder->writeLocalizedText($value->PostalCode);
        }
        if ($value->State !== null) {
            $encoder->writeLocalizedText($value->State);
        }
        if ($value->Country !== null) {
            $encoder->writeLocalizedText($value->Country);
        }
    }
}
