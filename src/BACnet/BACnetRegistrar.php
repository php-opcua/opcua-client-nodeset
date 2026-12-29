<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\BACnet;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class BACnetRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/BACnet_V2/',
    ];

    /**
     * @param bool $only If true, skip loading dependency registrars.
     * @param string[] $namespaceArray NamespaceArray of the server (i=2255). The indexes of the source file are used when it is empty.
     */
    public function __construct(public bool $only = false, private readonly array $namespaceArray = [])
    {
    }

    /**
     * @param ExtensionObjectRepository $repository
     * @return void
     */
    public function registerCodecs(ExtensionObjectRepository $repository): void
    {
        $this->register($repository, 'ns=1;i=5041', new Codecs\BACnetAddressCodec());
        $this->register($repository, 'ns=1;i=105025', new Codecs\BACnetAddressBindingCodec());
        $this->register($repository, 'ns=1;i=105027', new Codecs\BACnetCOVSubscriptionCodec());
        $this->register($repository, 'ns=1;i=105001', new Codecs\BACnetDailyScheduleCodec());
        $this->register($repository, 'ns=1;i=5019', new Codecs\BACnetDateCodec());
        $this->register($repository, 'ns=1;i=5017', new Codecs\BACnetDateRangeCodec());
        $this->register($repository, 'ns=1;i=5005', new Codecs\BACnetDateTimeCodec());
        $this->register($repository, 'ns=1;i=105031', new Codecs\BACnetDestinationCodec());
        $this->register($repository, 'ns=1;i=105003', new Codecs\BACnetDeviceObjectPropertyReferenceCodec());
        $this->register($repository, 'ns=1;i=105038', new Codecs\BACnetEventFaultParameterExtendedCodec());
        $this->register($repository, 'ns=1;i=105058', new Codecs\BACnetEventParameterBufferReadyCodec());
        $this->register($repository, 'ns=1;i=105009', new Codecs\BACnetEventParameterChangeOfBitstringCodec());
        $this->register($repository, 'ns=1;i=5081', new Codecs\BACnetEventParameterChangeOfCharacterStringCodec());
        $this->register($repository, 'ns=1;i=5024', new Codecs\BACnetEventParameterChangeOfLifeSafetyCodec());
        $this->register($repository, 'ns=1;i=105017', new Codecs\BACnetEventParameterChangeOfStateCodec());
        $this->register($repository, 'ns=1;i=105048', new Codecs\BACnetEventParameterChangeOfValueCodec());
        $this->register($repository, 'ns=1;i=105052', new Codecs\BACnetEventParameterCommandFailureCodec());
        $this->register($repository, 'ns=1;i=5010', new Codecs\BACnetEventParameterDoubleOutOfRangeCodec());
        $this->register($repository, 'ns=1;i=105054', new Codecs\BACnetEventParameterFloatingLimitCodec());
        $this->register($repository, 'ns=1;i=105056', new Codecs\BACnetEventParameterOutOfRangeCodec());
        $this->register($repository, 'ns=1;i=5064', new Codecs\BACnetEventParameterSignedOutOfRangeCodec());
        $this->register($repository, 'ns=1;i=105060', new Codecs\BACnetEventParameterUnsignedOutOfRangeCodec());
        $this->register($repository, 'ns=1;i=5083', new Codecs\BACnetEventParameterUnsignedRangeCodec());
        $this->register($repository, 'ns=1;i=105036', new Codecs\BACnetFaultParameterFaultCharacterstringCodec());
        $this->register($repository, 'ns=1;i=105040', new Codecs\BACnetFaultParameterFaultLifeSafetyCodec());
        $this->register($repository, 'ns=1;i=105042', new Codecs\BACnetFaultParameterFaultStateCodec());
        $this->register($repository, 'ns=1;i=105044', new Codecs\BACnetFaultParameterFaultStatusFlagsCodec());
        $this->register($repository, 'ns=1;i=5047', new Codecs\BACnetPropertyStatesCodec());
        $this->register($repository, 'ns=1;i=105029', new Codecs\BACnetRecipientProcessCodec());
        $this->register($repository, 'ns=1;i=105005', new Codecs\BACnetSpecialEventCodec());
        $this->register($repository, 'ns=1;i=5021', new Codecs\BACnetTimeCodec());
        $this->register($repository, 'ns=1;i=105007', new Codecs\BACnetTimeValueCodec());
        $this->register($repository, 'ns=1;i=105019', new Codecs\BACnetTimeValueValueCodec());
        $this->register($repository, 'ns=1;i=5013', new Codecs\BACnetWeekNDayCodec());
        $this->register($repository, 'ns=1;i=5125', new Codecs\BACnetDaysOfWeekCodec());
        $this->register($repository, 'ns=1;i=5129', new Codecs\BACnetEventTransitionBitsCodec());
        $this->register($repository, 'ns=1;i=5131', new Codecs\BACnetLimitEnableCodec());
        $this->register($repository, 'ns=1;i=5133', new Codecs\BACnetObjectTypeSupportedBitsCodec());
        $this->register($repository, 'ns=1;i=5135', new Codecs\BACnetServicesSupportedBitsCodec());
        $this->register($repository, 'ns=1;i=5146', new Codecs\BACnetStatusFlagsCodec());
        $this->register($repository, 'ns=1;i=5002', new Codecs\BACnetCalendarEntryCodec());
        $this->register($repository, 'ns=1;i=5011', new Codecs\BACnetClientCOVCodec());
        $this->register($repository, 'ns=1;i=5015', new Codecs\BACnetEventParameterCodec());
        $this->register($repository, 'ns=1;i=5085', new Codecs\BACnetEventParameterExtendedParametersCodec());
        $this->register($repository, 'ns=1;i=5023', new Codecs\BACnetFaultParameterCodec());
        $this->register($repository, 'ns=1;i=5028', new Codecs\BACnetMessageClassCodec());
        $this->register($repository, 'ns=1;i=5030', new Codecs\BACnetPriorityValueCodec());
        $this->register($repository, 'ns=1;i=5032', new Codecs\BACnetRecipientCodec());
        $this->register($repository, 'ns=1;i=5034', new Codecs\BACnetSpecialEventPeriodCodec());
        $this->register($repository, 'ns=1;i=5069', new Codecs\BACnetTimeStampCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            BACnetNodeIds::BACnetAction => Enums\BACnetAction::class,
            BACnetNodeIds::BACnetBackupState => Enums\BACnetBackupState::class,
            BACnetNodeIds::BACnetBinaryPV => Enums\BACnetBinaryPV::class,
            BACnetNodeIds::BACnetDay => Enums\BACnetDay::class,
            BACnetNodeIds::BACnetDayOfMonth => Enums\BACnetDayOfMonth::class,
            BACnetNodeIds::BACnetDayOfWeek => Enums\BACnetDayOfWeek::class,
            BACnetNodeIds::BACnetDeviceCommunicationEnabled => Enums\BACnetDeviceCommunicationEnabled::class,
            BACnetNodeIds::BACnetDeviceStatus => Enums\BACnetDeviceStatus::class,
            BACnetNodeIds::BACnetEventEnumType => Enums\BACnetEventEnumType::class,
            BACnetNodeIds::BACnetEventState => Enums\BACnetEventState::class,
            BACnetNodeIds::BACnetEventType => Enums\BACnetEventType::class,
            BACnetNodeIds::BACnetFaultType => Enums\BACnetFaultType::class,
            BACnetNodeIds::BACnetLifeSafetyMode => Enums\BACnetLifeSafetyMode::class,
            BACnetNodeIds::BACnetLifeSafetyOperation => Enums\BACnetLifeSafetyOperation::class,
            BACnetNodeIds::BACnetLifeSafetyState => Enums\BACnetLifeSafetyState::class,
            BACnetNodeIds::BACnetLoggingType => Enums\BACnetLoggingType::class,
            BACnetNodeIds::BACnetMessagePriority => Enums\BACnetMessagePriority::class,
            BACnetNodeIds::BACnetMonth => Enums\BACnetMonth::class,
            BACnetNodeIds::BACnetNodeType => Enums\BACnetNodeType::class,
            BACnetNodeIds::BACnetNotifyType => Enums\BACnetNotifyType::class,
            BACnetNodeIds::BACnetObjectTypeEnum => Enums\BACnetObjectTypeEnum::class,
            BACnetNodeIds::BACnetPolarity => Enums\BACnetPolarity::class,
            BACnetNodeIds::BACnetProgramError => Enums\BACnetProgramError::class,
            BACnetNodeIds::BACnetProgramRequest => Enums\BACnetProgramRequest::class,
            BACnetNodeIds::BACnetProgramStates => Enums\BACnetProgramStates::class,
            BACnetNodeIds::BACnetPropertyIdentifier => Enums\BACnetPropertyIdentifier::class,
            BACnetNodeIds::BACnetReinitializedStateofDevice => Enums\BACnetReinitializedStateofDevice::class,
            BACnetNodeIds::BACnetReliability => Enums\BACnetReliability::class,
            BACnetNodeIds::BACnetRestartReason => Enums\BACnetRestartReason::class,
            BACnetNodeIds::BACnetSegmentation => Enums\BACnetSegmentation::class,
        ] as $nodeId => $enumClass) {
            $serverNodeId = $this->serverNodeId($nodeId);
            if ($serverNodeId !== null) {
                $mappings[$serverNodeId] = $enumClass;
            }
        }

        return $mappings;
    }

    /**
     * @return GeneratedTypeRegistrar[]
     */
    public function dependencyRegistrars(): array
    {
        return [
        ];
    }

    private function register(ExtensionObjectRepository $repository, string $encodingId, ExtensionObjectCodec $codec): void
    {
        $serverNodeId = $this->serverNodeId($encodingId);
        if ($serverNodeId !== null) {
            $repository->register(NodeId::parse($serverNodeId), $codec);
        }
    }

    /**
     * Replace the namespace index of the source file with the one the server uses.
     *
     * @param string $nodeId
     * @return ?string Null when the server does not have the namespace.
     */
    private function serverNodeId(string $nodeId): ?string
    {
        if ($this->namespaceArray === [] || preg_match('/^ns=(\d+);(.+)$/s', $nodeId, $match) !== 1) {
            return $nodeId;
        }

        $index = array_search(self::NAMESPACE_URIS[(int) $match[1]] ?? null, $this->namespaceArray, true);

        return $index === false ? null : "ns={$index};{$match[2]}";
    }
}
