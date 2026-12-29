<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineTool;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class MachineToolRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/MachineTool/',
        2 => 'http://opcfoundation.org/UA/Machinery/',
        3 => 'http://opcfoundation.org/UA/DI/',
        4 => 'http://opcfoundation.org/UA/Machinery/Jobs/',
        5 => 'http://opcfoundation.org/UA/ISA95-JOBCONTROL_V2/',
        6 => 'http://opcfoundation.org/UA/IA/',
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
            MachineToolNodeIds::ChannelMode_2 => Enums\ChannelMode::class,
            MachineToolNodeIds::ChannelState_2 => Enums\ChannelState::class,
            MachineToolNodeIds::EDMGeneratorState_2 => Enums\EDMGeneratorState::class,
            MachineToolNodeIds::LaserState_2 => Enums\LaserState::class,
            MachineToolNodeIds::MachineOperationMode => Enums\MachineOperationMode::class,
            MachineToolNodeIds::PartQuality_4 => Enums\PartQuality::class,
            MachineToolNodeIds::ProcessIrregularity_4 => Enums\ProcessIrregularity::class,
            MachineToolNodeIds::ToolLifeIndication => Enums\ToolLifeIndication::class,
            MachineToolNodeIds::ToolLocked => Enums\ToolLocked::class,
            MachineToolNodeIds::ToolManagement => Enums\ToolManagement::class,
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
            new \PhpOpcua\Nodeset\Machinery\MachineryRegistrar(false, $this->namespaceArray),
            new \PhpOpcua\Nodeset\IA\IARegistrar(false, $this->namespaceArray),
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
