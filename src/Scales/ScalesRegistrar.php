<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\Scales;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class ScalesRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/Scales/V2/',
        2 => 'http://opcfoundation.org/UA/IA/',
        3 => 'http://opcfoundation.org/UA/DI/',
        4 => 'http://opcfoundation.org/UA/Machinery/',
        5 => 'http://opcfoundation.org/UA/PackML/',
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
        $this->register($repository, 'ns=1;i=97', new Codecs\PrintableWeightTypeCodec());
        $this->register($repository, 'ns=1;i=88', new Codecs\WeightTypeCodec());
        $this->register($repository, 'ns=1;i=106', new Codecs\RecipeReportElementTypeCodec());
        $this->register($repository, 'ns=1;i=103', new Codecs\RecipeTargetValueTypeCodec());
        $this->register($repository, 'ns=1;i=100', new Codecs\RecipeThresholdTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            ScalesNodeIds::DraftShieldType => Enums\DraftShieldType::class,
            ScalesNodeIds::EdgeOperator => Enums\EdgeOperator::class,
            ScalesNodeIds::EqualityAndRelationalOperator => Enums\EqualityAndRelationalOperator::class,
            ScalesNodeIds::RateControlMode_2 => Enums\RateControlMode::class,
            ScalesNodeIds::TareMode_20 => Enums\TareMode::class,
            ScalesNodeIds::ToleranceState_2 => Enums\ToleranceState::class,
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
