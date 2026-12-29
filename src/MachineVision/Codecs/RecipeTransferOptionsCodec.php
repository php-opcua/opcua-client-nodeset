<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\MachineVision\Types\RecipeTransferOptions;

/**
 * Codec for the RecipeTransferOptions structured data type.
 *
 * @generated
 */
class RecipeTransferOptionsCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return RecipeTransferOptions
     */
    public function decode(BinaryDecoder $decoder): RecipeTransferOptions
    {
        return new RecipeTransferOptions(
            (new RecipeIdInternalDataTypeCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new RecipeIdInternalDataTypeCodec())->encode($encoder, $value->InternalId);
    }
}
