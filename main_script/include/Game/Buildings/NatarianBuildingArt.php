<?php

namespace Game\Buildings;

final class NatarianBuildingArt
{
    private const ROOT = '/img/chronicles/natarian-buildings/g/';

    public static function applies(int $tribe): bool
    {
        return $tribe === 5 && defined('CHRONICLES_WAR') && CHRONICLES_WAR;
    }

    public static function url(int $tribe, int $gid, string $view = 'map', int $level = 0): ?string
    {
        if (!self::applies($tribe) || $gid < 5 || $gid > 46 || in_array($gid, [12, 16], true)) {
            return null;
        }
        if ($view === 'map' && $gid === 40) {
            $stage = min(5, intdiv(max(0, $level), 20) + ($level >= 90 ? 1 : 0));
            return self::ROOT . "buildings/natarian/g40_$stage.png";
        }
        $folders = [
            'map' => 'buildings/natarian/',
            'big' => 'buildings/natarian/big/',
            'upgrade' => 'upgradeView/buildingIllustrations/natarian/',
            'icon' => 'buildings/natarian/icon/',
        ];
        $suffix = $view === 'icon' ? 'Icon' : '';
        return self::ROOT . $folders[$view] . "g$gid$suffix.png";
    }

    public static function temporaryWallUrl(): string
    {
        return self::ROOT . 'buildings/natarian/temporary-wall.png';
    }
}
