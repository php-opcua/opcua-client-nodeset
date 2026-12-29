<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\CommercialKitchenEquipment;

use PhpOpcua\Client\Encoding\ExtensionObjectCodec;
use PhpOpcua\Client\Repository\ExtensionObjectRepository;
use PhpOpcua\Client\Repository\GeneratedTypeRegistrar;
use PhpOpcua\Client\Types\NodeId;

/**
 * Registers all generated codecs and enum mappings.
 *
 * @generated
 */
class CommercialKitchenEquipmentRegistrar implements GeneratedTypeRegistrar
{
    /** Namespaces of the source file, by the index its NodeIds use. */
    public const NAMESPACE_URIS = [
        0 => 'http://opcfoundation.org/UA/',
        1 => 'http://opcfoundation.org/UA/CommercialKitchenEquipment/',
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
    }

    /**
     * @return array<string, class-string<\BackedEnum>>
     */
    public function getEnumMappings(): array
    {
        $mappings = [];
        foreach ([
            CommercialKitchenEquipmentNodeIds::BeverageSMLEnumeration => Enums\BeverageSMLEnumeration::class,
            CommercialKitchenEquipmentNodeIds::ChamberModeEnumeration => Enums\ChamberModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::CoffeeMachineModeEnumeration => Enums\CoffeeMachineModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::CombiSteamerModeEnumeration => Enums\CombiSteamerModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::CookingKettleModeEnumeration => Enums\CookingKettleModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::CurrentStateEnumeration => Enums\CurrentStateEnumeration::class,
            CommercialKitchenEquipmentNodeIds::EnergySourceEnumeration => Enums\EnergySourceEnumeration::class,
            CommercialKitchenEquipmentNodeIds::FryerModeEnumeration => Enums\FryerModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::FryingPanModeEnumeration => Enums\FryingPanModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::GrillingZoneStateEnumeration => Enums\GrillingZoneStateEnumeration::class,
            CommercialKitchenEquipmentNodeIds::HygieneModeEnumeration => Enums\HygieneModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::MultiFunctionPanModeEnumeration => Enums\MultiFunctionPanModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::OperatingModeEnumeration => Enums\OperatingModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::OperationModeEnumeration => Enums\OperationModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::PastaCookerModeEnumeration => Enums\PastaCookerModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::PlatenPositionStateEnumeration => Enums\PlatenPositionStateEnumeration::class,
            CommercialKitchenEquipmentNodeIds::PressureCookingKettleModeEnumeration => Enums\PressureCookingKettleModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::ProgramModeEnumeration => Enums\ProgramModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::SignalModeEnumeration => Enums\SignalModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::SpecialCookingModeEnumeration => Enums\SpecialCookingModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::SpecialFunctionModeEnumeration => Enums\SpecialFunctionModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::StatusEnumeration => Enums\StatusEnumeration::class,
            CommercialKitchenEquipmentNodeIds::TrayModeEnumeration => Enums\TrayModeEnumeration::class,
            CommercialKitchenEquipmentNodeIds::TrayTypeEnumeration => Enums\TrayTypeEnumeration::class,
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
