<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Pumps;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class PumpsRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/Pumps/',
        2 => 'http://opcfoundation.org/UA/Machinery/',
        3 => 'http://opcfoundation.org/UA/DI/',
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
        $this->register($repository, 'ns=1;i=5013', new Codecs\DeclarationOfConformityOptionSetCodec());
        $this->register($repository, 'ns=1;i=5004', new Codecs\ExplosionProtectionOptionSetCodec());
        $this->register($repository, 'ns=1;i=5001', new Codecs\ExplosionZoneOptionSetCodec());
        $this->register($repository, 'ns=1;i=5007', new Codecs\OfferedControlModesOptionSetCodec());
        $this->register($repository, 'ns=1;i=5010', new Codecs\OfferedFieldbusesOptionSetCodec());
        $this->register($repository, 'ns=1;i=5016', new Codecs\PhysicalAddressDataTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            PumpsNodeIds::ControlModeEnum => Enums\ControlModeEnum::class,
            PumpsNodeIds::DistributionTypeEnum => Enums\DistributionTypeEnum::class,
            PumpsNodeIds::ExchangeModeEnum => Enums\ExchangeModeEnum::class,
            PumpsNodeIds::FieldbusEnum => Enums\FieldbusEnum::class,
            PumpsNodeIds::MaintenanceLevelEnum => Enums\MaintenanceLevelEnum::class,
            PumpsNodeIds::MultiPumpOperationModeEnum => Enums\MultiPumpOperationModeEnum::class,
            PumpsNodeIds::OperatingModeEnum => Enums\OperatingModeEnum::class,
            PumpsNodeIds::OperationModeEnum => Enums\OperationModeEnum::class,
            PumpsNodeIds::PortDirectionEnum => Enums\PortDirectionEnum::class,
            PumpsNodeIds::PumpClassEnum => Enums\PumpClassEnum::class,
            PumpsNodeIds::PumpKickModeEnum => Enums\PumpKickModeEnum::class,
            PumpsNodeIds::PumpRoleEnum => Enums\PumpRoleEnum::class,
            PumpsNodeIds::StateOfTheItemEnum => Enums\StateOfTheItemEnum::class,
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
