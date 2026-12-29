<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\DI\Types\ParameterResultDataType;

/**
 * Codec for the ParameterResultDataType structured data type.
 *
 * @generated
 */
class ParameterResultDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ParameterResultDataType
     */
    public function decode(BinaryDecoder $decoder): ParameterResultDataType
    {
        return new ParameterResultDataType(
            $this->readArray($decoder, fn () => $decoder->readQualifiedName()),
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
        $this->writeArray($encoder, $value->NodePath, fn ($item) => $encoder->writeQualifiedName($item));
        $encoder->writeUInt32($value->StatusCode);
        $this->writeDiagnosticInfo($encoder, $value->Diagnostics);
    }

    private function readArray(BinaryDecoder $decoder, callable $readItem): array
    {
        $count = $decoder->readInt32();
        if ($count > $decoder->getRemainingLength()) {
            throw new EncodingException("Array of {$count} elements is longer than the data.");
        }

        $items = [];
        for ($i = 0; $i < $count; $i++) {
            $items[] = $readItem();
        }

        return $items;
    }

    private function writeArray(BinaryEncoder $encoder, array $items, callable $writeItem): void
    {
        $encoder->writeInt32(count($items));
        foreach ($items as $item) {
            $writeItem($item);
        }
    }

    private function writeDiagnosticInfo(BinaryEncoder $encoder, array $info): void
    {
        if ($info !== []) {
            throw new EncodingException('Encoding a DiagnosticInfo is not supported.');
        }

        $encoder->writeByte(0);
    }
}
