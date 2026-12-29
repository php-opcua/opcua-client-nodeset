<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MTConnect;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class MTConnectRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/MTConnect/v2/',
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
        $this->register($repository, 'ns=1;i=2745', new Codecs\AssetEventDataTypeCodec());
        $this->register($repository, 'ns=1;i=2903', new Codecs\MessageDataTypeCodec());
        $this->register($repository, 'ns=1;i=2909', new Codecs\ThreeSpaceSampleDataTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            MTConnectNodeIds::MTCategoryType_2 => Enums\MTCategoryType::class,
            MTConnectNodeIds::MTCoordinateSystemType_2 => Enums\MTCoordinateSystemType::class,
            MTConnectNodeIds::MTRepresentationType_2 => Enums\MTRepresentationType::class,
            MTConnectNodeIds::MTResetTriggerType_2 => Enums\MTResetTriggerType::class,
            MTConnectNodeIds::MTStatisticType_2 => Enums\MTStatisticType::class,
            MTConnectNodeIds::MTSeverityDataType_2 => Enums\MTSeverityDataType::class,
            MTConnectNodeIds::QualifierDataType_2 => Enums\QualifierDataType::class,
            MTConnectNodeIds::ActiveStateDataType_2 => Enums\ActiveStateDataType::class,
            MTConnectNodeIds::AvailabilityDataType_2 => Enums\AvailabilityDataType::class,
            MTConnectNodeIds::AxisCouplingDataType_2 => Enums\AxisCouplingDataType::class,
            MTConnectNodeIds::AxisStateDataType_2 => Enums\AxisStateDataType::class,
            MTConnectNodeIds::CompositionStateDataType_2 => Enums\CompositionStateDataType::class,
            MTConnectNodeIds::ControllerModeDataType_2 => Enums\ControllerModeDataType::class,
            MTConnectNodeIds::DirectionDataType_2 => Enums\DirectionDataType::class,
            MTConnectNodeIds::EmergencyStopDataType_2 => Enums\EmergencyStopDataType::class,
            MTConnectNodeIds::ExecutionDataType_2 => Enums\ExecutionDataType::class,
            MTConnectNodeIds::FunctionalModeDataType_2 => Enums\FunctionalModeDataType::class,
            MTConnectNodeIds::InterfaceStateDataType_2 => Enums\InterfaceStateDataType::class,
            MTConnectNodeIds::InterfaceStatusDataType_2 => Enums\InterfaceStatusDataType::class,
            MTConnectNodeIds::OnOffDataType_2 => Enums\OnOffDataType::class,
            MTConnectNodeIds::OpenStateDataType_2 => Enums\OpenStateDataType::class,
            MTConnectNodeIds::PathModeDataType_2 => Enums\PathModeDataType::class,
            MTConnectNodeIds::ProgramEditDataType_2 => Enums\ProgramEditDataType::class,
            MTConnectNodeIds::RotaryModeDataType_2 => Enums\RotaryModeDataType::class,
            MTConnectNodeIds::YesNoDataType_2 => Enums\YesNoDataType::class,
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
