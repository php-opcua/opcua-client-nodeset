<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\FDI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\FDI\Types\TransferIncident;

/**
 * Codec for the TransferIncident structured data type.
 *
 * @generated
 */
class TransferIncidentCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return TransferIncident
     */
    public function decode(BinaryDecoder $decoder): TransferIncident
    {
        return new TransferIncident(
            $decoder->readNodeId(),
            $decoder->readUInt32(),
            $decoder->readDiagnosticInfo(),
        );
    }

    /**
     * @param BinaryEncoder $encoder
     * @param mixed $value
     * @return void
     */
    public function encode(BinaryEncoder $encoder, mixed $value): void
    {
        $encoder->writeNodeId($value->ContextNodeId);
        $encoder->writeUInt32($value->StatusCode);
        $this->writeDiagnosticInfo($encoder, $value->Diagnostics);
    }

    private function writeDiagnosticInfo(BinaryEncoder $encoder, array $info): void
    {
        if ($info !== []) {
            throw new EncodingException('Encoding a DiagnosticInfo is not supported.');
        }

        $encoder->writeByte(0);
    }
}
