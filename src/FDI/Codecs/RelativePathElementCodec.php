<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\FDI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\FDI\Types\RelativePathElement;

/**
 * Codec for the RelativePathElement structured data type.
 *
 * @generated
 */
class RelativePathElementCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RelativePathElement
     */
    public function decode(BinaryDecoder $decoder): RelativePathElement
    {
        return new RelativePathElement(
            $decoder->readNodeId(),
            $decoder->readBoolean(),
            $decoder->readBoolean(),
            $decoder->readQualifiedName(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeNodeId($value->ReferenceTypeId);
        $encoder->writeBoolean($value->IsInverse);
        $encoder->writeBoolean($value->IncludeSubtypes);
        $encoder->writeQualifiedName($value->TargetName);
    }
}
