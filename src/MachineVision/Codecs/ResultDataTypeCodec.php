<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Codecs;

use PhpOpcua\Client\Encoding\BinaryDecoder;
use PhpOpcua\Client\Encoding\BinaryEncoder;
use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Exception\EncodingException;
use PhpOpcua\Nodeset\MachineVision\Types\ResultDataType;

/**
 * Codec for the ResultDataType structured data type.
 *
 * @generated
 */
class ResultDataTypeCodec implements ExtensionObjectCodec
{
    /**
     * @param BinaryDecoder $decoder
     * @return ResultDataType
     */
    public function decode(BinaryDecoder $decoder): ResultDataType
    {
        $mask = $decoder->readUInt32();
        if (($mask & ~0x1FF) !== 0) {
            throw new EncodingException(sprintf('ResultDataType: unknown optional fields in the encoding mask 0x%X.', $mask));
        }

        return new ResultDataType(
            (new ResultIdDataTypeCodec())->decode($decoder),
            ($mask & 0x1) !== 0 ? $decoder->readBoolean() : null,
            $decoder->readBoolean(),
            ($mask & 0x2) !== 0 ? $decoder->readBoolean() : null,
            $decoder->readInt32(),
            ($mask & 0x4) !== 0 ? (new MeasIdDataTypeCodec())->decode($decoder) : null,
            ($mask & 0x8) !== 0 ? (new PartIdDataTypeCodec())->decode($decoder) : null,
            ($mask & 0x10) !== 0 ? (new RecipeIdExternalDataTypeCodec())->decode($decoder) : null,
            (new RecipeIdInternalDataTypeCodec())->decode($decoder),
            ($mask & 0x20) !== 0 ? (new ProductIdDataTypeCodec())->decode($decoder) : null,
            ($mask & 0x40) !== 0 ? (new ConfigurationIdDataTypeCodec())->decode($decoder) : null,
            (new ConfigurationIdDataTypeCodec())->decode($decoder),
            (new JobIdDataTypeCodec())->decode($decoder),
            $decoder->readDateTime(),
            ($mask & 0x80) !== 0 ? (new ProcessingTimesDataTypeCodec())->decode($decoder) : null,
            ($mask & 0x100) !== 0 ? $this->readArray($decoder, fn () => $decoder->readVariant()) : null,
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
        $mask |= $value->HasTransferableDataOnFile !== null ? 0x1 : 0;
        $mask |= $value->IsSimulated !== null ? 0x2 : 0;
        $mask |= $value->MeasId !== null ? 0x4 : 0;
        $mask |= $value->PartId !== null ? 0x8 : 0;
        $mask |= $value->ExternalRecipeId !== null ? 0x10 : 0;
        $mask |= $value->ProductId !== null ? 0x20 : 0;
        $mask |= $value->ExternalConfigurationId !== null ? 0x40 : 0;
        $mask |= $value->ProcessingTimes !== null ? 0x80 : 0;
        $mask |= $value->ResultContent !== null ? 0x100 : 0;
        $encoder->writeUInt32($mask);
        (new ResultIdDataTypeCodec())->encode($encoder, $value->ResultId);
        if ($value->HasTransferableDataOnFile !== null) {
            $encoder->writeBoolean($value->HasTransferableDataOnFile);
        }
        $encoder->writeBoolean($value->IsPartial);
        if ($value->IsSimulated !== null) {
            $encoder->writeBoolean($value->IsSimulated);
        }
        $encoder->writeInt32($value->ResultState);
        if ($value->MeasId !== null) {
            (new MeasIdDataTypeCodec())->encode($encoder, $value->MeasId);
        }
        if ($value->PartId !== null) {
            (new PartIdDataTypeCodec())->encode($encoder, $value->PartId);
        }
        if ($value->ExternalRecipeId !== null) {
            (new RecipeIdExternalDataTypeCodec())->encode($encoder, $value->ExternalRecipeId);
        }
        (new RecipeIdInternalDataTypeCodec())->encode($encoder, $value->InternalRecipeId);
        if ($value->ProductId !== null) {
            (new ProductIdDataTypeCodec())->encode($encoder, $value->ProductId);
        }
        if ($value->ExternalConfigurationId !== null) {
            (new ConfigurationIdDataTypeCodec())->encode($encoder, $value->ExternalConfigurationId);
        }
        (new ConfigurationIdDataTypeCodec())->encode($encoder, $value->InternalConfigurationId);
        (new JobIdDataTypeCodec())->encode($encoder, $value->JobId);
        $encoder->writeDateTime($value->CreationTime);
        if ($value->ProcessingTimes !== null) {
            (new ProcessingTimesDataTypeCodec())->encode($encoder, $value->ProcessingTimes);
        }
        if ($value->ResultContent !== null) {
            $this->writeArray($encoder, $value->ResultContent, fn ($item) => $encoder->writeVariant($item));
        }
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
}
