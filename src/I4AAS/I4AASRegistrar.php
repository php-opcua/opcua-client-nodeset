<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\I4AAS;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class I4AASRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/I4AAS/',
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
        $this->register($repository, 'ns=1;i=5038', new Codecs\AASKeyDataTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            I4AASNodeIds::AASAssetKindDataType => Enums\AASAssetKindDataType::class,
            I4AASNodeIds::AASCategoryDataType => Enums\AASCategoryDataType::class,
            I4AASNodeIds::AASDataTypeIEC61360DataType => Enums\AASDataTypeIEC61360DataType::class,
            I4AASNodeIds::AASEntityTypeDataType => Enums\AASEntityTypeDataType::class,
            I4AASNodeIds::AASIdentifierTypeDataType => Enums\AASIdentifierTypeDataType::class,
            I4AASNodeIds::AASKeyElementsDataType => Enums\AASKeyElementsDataType::class,
            I4AASNodeIds::AASKeyTypeDataType => Enums\AASKeyTypeDataType::class,
            I4AASNodeIds::AASLevelTypeDataType => Enums\AASLevelTypeDataType::class,
            I4AASNodeIds::AASModelingKindDataType => Enums\AASModelingKindDataType::class,
            I4AASNodeIds::AASValueTypeDataType => Enums\AASValueTypeDataType::class,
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
