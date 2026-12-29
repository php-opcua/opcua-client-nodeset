<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MachineVision;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class MachineVisionRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/MachineVision',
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
        $this->register($repository, 'ns=1;i=5090', new Codecs\ConfigurationIdDataTypeCodec());
        $this->register($repository, 'ns=1;i=5002', new Codecs\RecipeIdExternalDataTypeCodec());
        $this->register($repository, 'ns=1;i=5268', new Codecs\RecipeIdInternalDataTypeCodec());
        $this->register($repository, 'ns=1;i=5088', new Codecs\ConfigurationDataTypeCodec());
        $this->register($repository, 'ns=1;i=5246', new Codecs\ConfigurationTransferOptionsCodec());
        $this->register($repository, 'ns=1;i=5008', new Codecs\JobIdDataTypeCodec());
        $this->register($repository, 'ns=1;i=5006', new Codecs\MeasIdDataTypeCodec());
        $this->register($repository, 'ns=1;i=5013', new Codecs\PartIdDataTypeCodec());
        $this->register($repository, 'ns=1;i=5016', new Codecs\ProcessingTimesDataTypeCodec());
        $this->register($repository, 'ns=1;i=5272', new Codecs\ProductDataTypeCodec());
        $this->register($repository, 'ns=1;i=5224', new Codecs\ProductIdDataTypeCodec());
        $this->register($repository, 'ns=1;i=5248', new Codecs\RecipeTransferOptionsCodec());
        $this->register($repository, 'ns=1;i=5018', new Codecs\ResultDataTypeCodec());
        $this->register($repository, 'ns=1;i=5274', new Codecs\ResultIdDataTypeCodec());
        $this->register($repository, 'ns=1;i=5276', new Codecs\ResultTransferOptionsCodec());
        $this->register($repository, 'ns=1;i=5278', new Codecs\SystemStateDescriptionDataTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            MachineVisionNodeIds::SystemStateDataType => Enums\SystemStateDataType::class,
            MachineVisionNodeIds::TriStateBooleanDataType => Enums\TriStateBooleanDataType::class,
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
