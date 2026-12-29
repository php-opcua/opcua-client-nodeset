<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\DI\Types\FxPathElement;

/**
 * Codec for the FxPathElement structured data type.
 *
 * @generated
 */
class FxPathElementCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return FxPathElement
     */
    public function decode(BinaryDecoder $decoder): FxPathElement
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x3) !== 0) {
            throw new EncodingException(sprintf('FxPathElement: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new FxPathElement(
            $decoder->readNodeId(),
            ($mask & 0x1) !== 0 ? $decoder->readUInt16() : null,
            ($mask & 0x2) !== 0 ? $decoder->readString() : null,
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
        $mask |= $value->ConnectorId !== null ? 0x1 : 0;
        $mask |= $value->ConnectorName !== null ? 0x2 : 0;
        $encoder->writeUInt32($mask);
        $encoder->writeNodeId($value->AssetConnectorType);
        if ($value->ConnectorId !== null) {
            $encoder->writeUInt16($value->ConnectorId);
        }
        if ($value->ConnectorName !== null) {
            $encoder->writeString($value->ConnectorName);
        }
    }
}
