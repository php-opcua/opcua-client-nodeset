<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\TMC;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class TMCRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/TMC/v2/',
        2 => 'http://opcfoundation.org/UA/DI/',
        3 => 'http://opcfoundation.org/UA/PackML/',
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
        $this->register($repository, 'ns=1;i=5024', new Codecs\DataDescriptionTypeCodec());
        $this->register($repository, 'ns=1;i=5001', new Codecs\DataDefinitionTypeCodec());
        $this->register($repository, 'ns=1;i=5005', new Codecs\DataValueTypeCodec());
        $this->register($repository, 'ns=1;i=5064', new Codecs\DataSetDefinitionTypeCodec());
        $this->register($repository, 'ns=1;i=5003', new Codecs\DataSetEntryTypeCodec());
        $this->register($repository, 'ns=1;i=5045', new Codecs\DataSetTypeCodec());
        $this->register($repository, 'ns=1;i=5007', new Codecs\MaterialDefinitionTypeCodec());
        $this->register($repository, 'ns=1;i=5307', new Codecs\MaterialListItemTypeCodec());
        $this->register($repository, 'ns=1;i=5309', new Codecs\MaterialListTypeCodec());
        $this->register($repository, 'ns=1;i=5010', new Codecs\MaterialLotTypeCodec());
        $this->register($repository, 'ns=1;i=5039', new Codecs\MaterialPointTypeCodec());
        $this->register($repository, 'ns=1;i=5041', new Codecs\MaterialStorageBufferDataTypeCodec());
        $this->register($repository, 'ns=1;i=5013', new Codecs\MaterialSublotTypeCodec());
        $this->register($repository, 'ns=1;i=5036', new Codecs\MessageTypeCodec());
        $this->register($repository, 'ns=1;i=5144', new Codecs\RootCauseMessageTypeCodec());
        $this->register($repository, 'ns=1;i=5052', new Codecs\MethodExecutionFeedbackTypeCodec());
        $this->register($repository, 'ns=1;i=5043', new Codecs\ProductionOrderHeaderTypeCodec());
        $this->register($repository, 'ns=1;i=5311', new Codecs\ProductionOrderTypeCodec());
        $this->register($repository, 'ns=1;i=9261', new Codecs\OrchestrationProductionOrderTypeCodec());
        $this->register($repository, 'ns=1;i=5146', new Codecs\RootCauseGroupTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            TMCNodeIds::CommandEnumeration => Enums\CommandEnumeration::class,
            TMCNodeIds::ControlModeEnumeration => Enums\ControlModeEnumeration::class,
            TMCNodeIds::MaterialIntegrityAgentEnumeration => Enums\MaterialIntegrityAgentEnumeration::class,
            TMCNodeIds::MaterialStockStatusEnumeration => Enums\MaterialStockStatusEnumeration::class,
            TMCNodeIds::MaterialValidationStatusEnumeration => Enums\MaterialValidationStatusEnumeration::class,
            TMCNodeIds::MotorDirectionEnumeration => Enums\MotorDirectionEnumeration::class,
            TMCNodeIds::ParameterDependencyEnumeration => Enums\ParameterDependencyEnumeration::class,
            TMCNodeIds::ProductionStatusEnumeration => Enums\ProductionStatusEnumeration::class,
            TMCNodeIds::StateEnumeration => Enums\StateEnumeration::class,
            TMCNodeIds::StorageLogicEnumeration => Enums\StorageLogicEnumeration::class,
            TMCNodeIds::StorageMixingLogicEnumeration => Enums\StorageMixingLogicEnumeration::class,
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
            new \PhpOpcua\Nodeset\DI\DiRegistrar(false, $this->namespaceArray),
            new \PhpOpcua\Nodeset\PackML\PackMLRegistrar(false, $this->namespaceArray),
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
