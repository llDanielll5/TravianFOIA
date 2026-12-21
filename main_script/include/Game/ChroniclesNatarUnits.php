<?php

namespace Game;

final class ChroniclesNatarUnits
{
    // Costs are ordered as wood, clay, iron and crop. Training times are real seconds at 1×.
    private const UNITS = [
        41 => ['cost' => [100, 110, 90, 40], 'time' => 1400, 'stats' => [20, 35, 50], 'upkeep' => 1],
        42 => ['cost' => [150, 130, 180, 60], 'time' => 1800, 'stats' => [65, 30, 10], 'upkeep' => 1],
        43 => ['cost' => [220, 200, 260, 90], 'time' => 2500, 'stats' => [100, 90, 75], 'upkeep' => 1],
        44 => ['cost' => [140, 110, 60, 50], 'time' => 1500, 'stats' => [0, 10, 10], 'upkeep' => 1],
        45 => ['cost' => [550, 460, 410, 180], 'time' => 3600, 'stats' => [155, 80, 50], 'upkeep' => 2],
        46 => ['cost' => [680, 580, 720, 240], 'time' => 4200, 'stats' => [170, 140, 80], 'upkeep' => 3],
        47 => ['cost' => [850, 750, 650, 450], 'time' => 5200, 'stats' => [250, 120, 150], 'upkeep' => 4],
        48 => ['cost' => [950, 1150, 600, 200], 'time' => 8500, 'stats' => [60, 45, 10], 'upkeep' => 5],
        49 => ['cost' => [35000, 30000, 40000, 25000], 'time' => 80000, 'stats' => [80, 50, 50], 'upkeep' => 4],
        50 => ['cost' => [5800, 6500, 5800, 5800], 'time' => 25000, 'stats' => [30, 40, 40], 'upkeep' => 1],
    ];

    private const REQUIREMENTS = [
        41 => [19 => 1],
        42 => [19 => 3, 22 => 2],
        43 => [19 => 8, 22 => 7],
        44 => [19 => 3, 22 => 4],
        45 => [20 => 5, 22 => 5],
        46 => [20 => 10, 22 => 10],
        47 => [20 => 15, 22 => 15],
        48 => [21 => 10, 22 => 12],
        49 => [22 => 20],
        50 => [],
    ];

    private const RAID_CAPACITY = [41 => 35, 42 => 45, 43 => 30, 45 => 80, 46 => 70, 50 => 3000];

    public static function forPlayer(int $unitId, int $ownerId): ?array
    {
        return $ownerId > 2 ? self::forWorld($unitId) : null;
    }

    public static function forWorld(int $unitId): ?array
    {
        if (!defined('CHRONICLES_WAR') || !CHRONICLES_WAR) {
            return null;
        }
        if (!isset(self::UNITS[$unitId])) return null;
        return self::UNITS[$unitId] + ['carry' => self::RAID_CAPACITY[$unitId] ?? 0];
    }

    public static function requirements(int $unitId): array
    {
        return self::REQUIREMENTS[$unitId] ?? [];
    }

    public static function minimumExpansionLevel(int $unitId): int
    {
        return [49 => 15, 50 => 10][$unitId] ?? 0;
    }

    public static function trainingUnits(int $buildingId): array
    {
        switch ($buildingId) {
            case 19:
            case 29:
                return [41, 42, 43, 44];
            case 20:
            case 30:
                return [45, 46, 47];
            case 21:
                return [48];
            case 25:
            case 26:
            case 44:
                return [49, 50];
            default:
                return [];
        }
    }

    public static function trainingRequirements(int $unitId, int $buildingId, int $buildingLevel, callable $highestLevel): array
    {
        $missing = [];
        foreach (self::requirements($unitId) as $gid => $level) {
            if ($highestLevel($gid) < $level) $missing[$gid] = $level;
        }
        $minimum = self::minimumExpansionLevel($unitId);
        if ($buildingLevel < $minimum) $missing[$buildingId] = $minimum;
        return $missing;
    }
}
