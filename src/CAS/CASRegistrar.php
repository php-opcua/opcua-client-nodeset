<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\CAS;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class CASRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/CAS/',
        2 => 'http://opcfoundation.org/UA/Machinery/',
        3 => 'http://opcfoundation.org/UA/DI/',
        4 => 'http://opcfoundation.org/UA/IA/',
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
        $this->register($repository, 'ns=1;i=5042', new Codecs\FilterClassDataTypeCodec());
        $this->register($repository, 'ns=1;i=5175', new Codecs\SensorTechnologyOptionSetCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            CASNodeIds::AirnetHealthStateEnum => Enums\AirnetHealthStateEnum::class,
            CASNodeIds::AirnetIntegratedStateEnum => Enums\AirnetIntegratedStateEnum::class,
            CASNodeIds::AirnetOperatingStateEnum => Enums\AirnetOperatingStateEnum::class,
            CASNodeIds::CompressorOperatingStateEnum => Enums\CompressorOperatingStateEnum::class,
            CASNodeIds::CompressorTypeEnum => Enums\CompressorTypeEnum::class,
            CASNodeIds::ConverterTypeEnum => Enums\ConverterTypeEnum::class,
            CASNodeIds::DisplacementTypeEnum => Enums\DisplacementTypeEnum::class,
            CASNodeIds::DrainTypeEnum => Enums\DrainTypeEnum::class,
            CASNodeIds::DryerOperatingStateEnum => Enums\DryerOperatingStateEnum::class,
            CASNodeIds::DryerTypeEnum => Enums\DryerTypeEnum::class,
            CASNodeIds::FilterClassEnum => Enums\FilterClassEnum::class,
            CASNodeIds::FilterTypeEnum => Enums\FilterTypeEnum::class,
            CASNodeIds::FluidTypeEnum => Enums\FluidTypeEnum::class,
            CASNodeIds::HealthStateEnum => Enums\HealthStateEnum::class,
            CASNodeIds::IntegratedStateEnum => Enums\IntegratedStateEnum::class,
            CASNodeIds::IpVersionEnum => Enums\IpVersionEnum::class,
            CASNodeIds::LubricationTypeEnum => Enums\LubricationTypeEnum::class,
            CASNodeIds::OperatingStateEnum => Enums\OperatingStateEnum::class,
            CASNodeIds::ReceiverTypeEnum => Enums\ReceiverTypeEnum::class,
            CASNodeIds::SensorTypeEnum => Enums\SensorTypeEnum::class,
            CASNodeIds::SeparatorTypeEnum => Enums\SeparatorTypeEnum::class,
            CASNodeIds::ValveTypeEnum => Enums\ValveTypeEnum::class,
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
            new \PhpOpcua\Nodeset\IA\IARegistrar(false, $this->namespaceArray),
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
