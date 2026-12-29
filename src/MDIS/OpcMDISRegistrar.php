<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\MDIS;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class OpcMDISRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/MDIS',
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
        $this->register($repository, 'ns=1;i=1484', new Codecs\MDISVersionDataTypeCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            OpcMDISNodeIds::ArbitrationModeEnum => Enums\ArbitrationModeEnum::class,
            OpcMDISNodeIds::ChokeCommandEnum => Enums\ChokeCommandEnum::class,
            OpcMDISNodeIds::ChokeMoveEnum => Enums\ChokeMoveEnum::class,
            OpcMDISNodeIds::CIMVMoveEnum => Enums\CIMVMoveEnum::class,
            OpcMDISNodeIds::CIMVOperationModeEnum => Enums\CIMVOperationModeEnum::class,
            OpcMDISNodeIds::CommandEnum => Enums\CommandEnum::class,
            OpcMDISNodeIds::MotorOperationEnum => Enums\MotorOperationEnum::class,
            OpcMDISNodeIds::MotorStateEnum => Enums\MotorStateEnum::class,
            OpcMDISNodeIds::SEMEnum => Enums\SEMEnum::class,
            OpcMDISNodeIds::SetCalculatedPositionEnum => Enums\SetCalculatedPositionEnum::class,
            OpcMDISNodeIds::SignatureStatusEnum => Enums\SignatureStatusEnum::class,
            OpcMDISNodeIds::ValvePositionEnum => Enums\ValvePositionEnum::class,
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
