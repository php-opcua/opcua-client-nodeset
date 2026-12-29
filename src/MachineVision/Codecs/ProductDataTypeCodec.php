<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\MachineVision\Types\ProductDataType;

/**
 * Codec for the ProductDataType structured data type.
 *
 * @generated
 */
class ProductDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ProductDataType
     */
    public function decode(BinaryDecoder $decoder): ProductDataType
    {
        return new ProductDataType(
            (new ProductIdDataTypeCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new ProductIdDataTypeCodec())->encode($encoder, $value->ExternalId);
    }
}
