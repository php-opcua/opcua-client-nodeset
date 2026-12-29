<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Nodeset\MachineVision\Types\ResultTransferOptions;

/**
 * Codec for the ResultTransferOptions structured data type.
 *
 * @generated
 */
class ResultTransferOptionsCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ResultTransferOptions
     */
    public function decode(BinaryDecoder $decoder): ResultTransferOptions
    {
        return new ResultTransferOptions(
            (new ResultIdDataTypeCodec())->decode($decoder),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        (new ResultIdDataTypeCodec())->encode($encoder, $value->Id);
    }
}
