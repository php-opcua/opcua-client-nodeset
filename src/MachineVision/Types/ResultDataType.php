<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision\Types;

/**
 * DTO for the ResultDataType structured data type.
 *
 * @generated
 */
readonly class ResultDataType
{
    public function __construct(
        public ResultIdDataType $ResultId,
        public ?bool $HasTransferableDataOnFile,
        public bool $IsPartial,
        public ?bool $IsSimulated,
        public int $ResultState,
        public ?MeasIdDataType $MeasId,
        public ?PartIdDataType $PartId,
        public ?RecipeIdExternalDataType $ExternalRecipeId,
        public RecipeIdInternalDataType $InternalRecipeId,
        public ?ProductIdDataType $ProductId,
        public ?ConfigurationIdDataType $ExternalConfigurationId,
        public ConfigurationIdDataType $InternalConfigurationId,
        public JobIdDataType $JobId,
        public ?\DateTimeImmutable $CreationTime,
        public ?ProcessingTimesDataType $ProcessingTimes,
        public ?array $ResultContent,
    ) {
    }
}
