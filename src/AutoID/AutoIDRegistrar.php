<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\AutoID;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class AutoIDRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/AutoID/',
        2 => 'http://opcfoundation.org/UA/DI/',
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
        $this->register($repository, 'ns=1;i=5022', new Codecs\AccessResultCodec());
        $this->register($repository, 'ns=1;i=5024', new Codecs\RfidAccessResultCodec());
        $this->register($repository, 'ns=1;i=5017', new Codecs\AntennaNameIdPairCodec());
        $this->register($repository, 'ns=1;i=5034', new Codecs\DhcpGeoConfCoordinateCodec());
        $this->register($repository, 'ns=1;i=5028', new Codecs\LocalCoordinateCodec());
        $this->register($repository, 'ns=1;i=5007', new Codecs\PositionCodec());
        $this->register($repository, 'ns=1;i=5009', new Codecs\RfidSightingCodec());
        $this->register($repository, 'ns=1;i=5050', new Codecs\RotationCodec());
        $this->register($repository, 'ns=1;i=5036', new Codecs\ScanDataEpcCodec());
        $this->register($repository, 'ns=1;i=5004', new Codecs\OcrScanResultCodec());
        $this->register($repository, 'ns=1;i=5040', new Codecs\OpticalScanResultCodec());
        $this->register($repository, 'ns=1;i=5052', new Codecs\OpticalVerifierScanResultCodec());
        $this->register($repository, 'ns=1;i=5011', new Codecs\RfidScanResultCodec());
        $this->register($repository, 'ns=1;i=5048', new Codecs\RtlsLocationResultCodec());
        $this->register($repository, 'ns=1;i=5015', new Codecs\ScanSettingsCodec());
        $this->register($repository, 'ns=1;i=5013', new Codecs\LocationCodec());
        $this->register($repository, 'ns=1;i=5030', new Codecs\ScanDataCodec());
        $this->register($repository, 'ns=1;i=5046', new Codecs\WGS84CoordinateCodec());
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            AutoIDNodeIds::AutoIdOperationStatusEnumeration => Enums\AutoIdOperationStatusEnumeration::class,
            AutoIDNodeIds::DeviceStatusEnumeration => Enums\DeviceStatusEnumeration::class,
            AutoIDNodeIds::LocationTypeEnumeration => Enums\LocationTypeEnumeration::class,
            AutoIDNodeIds::RfidLockOperationEnumeration => Enums\RfidLockOperationEnumeration::class,
            AutoIDNodeIds::RfidLockRegionEnumeration => Enums\RfidLockRegionEnumeration::class,
            AutoIDNodeIds::RfidPasswordTypeEnumeration => Enums\RfidPasswordTypeEnumeration::class,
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
