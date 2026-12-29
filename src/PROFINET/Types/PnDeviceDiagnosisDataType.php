<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\PROFINET\Types;

use PhpOpcua\Client\Types\LocalizedText;
use PhpOpcua\Nodeset\PROFINET\Enums;

/**
 * DTO for the PnDeviceDiagnosisDataType structured data type.
 *
 * @generated
 */
readonly class PnDeviceDiagnosisDataType
{
    public function __construct(
        public int $API,
        public int $Slot,
        public int $Subslot,
        public int $ChannelNumber,
        public Enums\PnChannelTypeEnumeration|int $Type,
        public Enums\PnChannelAccumulativeEnumeration|int $Accumulative,
        public Enums\PnChannelMaintenanceEnumeration|int $Maintenance,
        public Enums\PnChannelSpecifierEnumeration|int $Specifier,
        public Enums\PnChannelDirectionEnumeration|int $Direction,
        public int $UserStructureIdentifier,
        public int $ChannelErrorType,
        public int $ExtChannelErrorType,
        public int $ExtChannelAddValue,
        public int $QualifiedChannelQualifier,
        public ?string $ManufacturerData,
        public LocalizedText $Message,
        public LocalizedText $HelpText,
    ) {
    }
}
