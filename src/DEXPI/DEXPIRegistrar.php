<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DEXPI;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class DEXPIRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/DEXPI/',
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
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            DEXPINodeIds::SiphonClassification => Enums\SiphonClassification::class,
            DEXPINodeIds::PipingNetworkSegmentFlowClassification => Enums\PipingNetworkSegmentFlowClassification::class,
            DEXPINodeIds::GuaranteedSupplyFunctionClassification => Enums\GuaranteedSupplyFunctionClassification::class,
            DEXPINodeIds::FireResistantArtefactClassification => Enums\FireResistantArtefactClassification::class,
            DEXPINodeIds::OnHoldClassification => Enums\OnHoldClassification::class,
            DEXPINodeIds::QualityRelevanceClassification => Enums\QualityRelevanceClassification::class,
            DEXPINodeIds::ConfidentialityClassification => Enums\ConfidentialityClassification::class,
            DEXPINodeIds::ExplosionProofArtefactClassification => Enums\ExplosionProofArtefactClassification::class,
            DEXPINodeIds::PipingClassBreakClassification => Enums\PipingClassBreakClassification::class,
            DEXPINodeIds::NominalPressureStandardClassification => Enums\NominalPressureStandardClassification::class,
            DEXPINodeIds::GmpRelevanceClassification => Enums\GmpRelevanceClassification::class,
            DEXPINodeIds::NumberOfPortsClassification => Enums\NumberOfPortsClassification::class,
            DEXPINodeIds::DetonationProofArtefactClassification => Enums\DetonationProofArtefactClassification::class,
            DEXPINodeIds::CompositionBreakClassification => Enums\CompositionBreakClassification::class,
            DEXPINodeIds::NodeFlowClassification => Enums\NodeFlowClassification::class,
            DEXPINodeIds::InsulationBreakClassification => Enums\InsulationBreakClassification::class,
            DEXPINodeIds::NominalDiameterStandardClassification => Enums\NominalDiameterStandardClassification::class,
            DEXPINodeIds::PipingNetworkSegmentSlopeClassification => Enums\PipingNetworkSegmentSlopeClassification::class,
            DEXPINodeIds::PipingClassArtefactClassification => Enums\PipingClassArtefactClassification::class,
            DEXPINodeIds::HeatTracingTypeClassification => Enums\HeatTracingTypeClassification::class,
            DEXPINodeIds::SignalConveyingTypeClassification => Enums\SignalConveyingTypeClassification::class,
            DEXPINodeIds::PrimarySecondaryPipingNetworkSegmentClassification => Enums\PrimarySecondaryPipingNetworkSegmentClassification::class,
            DEXPINodeIds::ChamberFunctionClassification => Enums\ChamberFunctionClassification::class,
            DEXPINodeIds::OperationClassification => Enums\OperationClassification::class,
            DEXPINodeIds::NominalDiameterBreakClassification => Enums\NominalDiameterBreakClassification::class,
            DEXPINodeIds::FailActionClassification => Enums\FailActionClassification::class,
            DEXPINodeIds::JacketedPipeClassification => Enums\JacketedPipeClassification::class,
            DEXPINodeIds::LocationClassification => Enums\LocationClassification::class,
            DEXPINodeIds::PortStatusClassification => Enums\PortStatusClassification::class,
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
