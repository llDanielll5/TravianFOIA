<?php

if (PHP_SAPI !== 'cli') exit(1);

require __DIR__ . '/world.php';
require __DIR__ . '/env.php';
set_error_handler(static function ($severity, $message, $file, $line) {
    if (strpos($message, 'libpng warning: iCCP') !== false) return true;
    throw new ErrorException($message, 0, $severity, $file, $line);
});
define('INCLUDE_PATH', dirname(__DIR__) . '/main_script/include');
require INCLUDE_PATH . '/Game/Formulas.php';
require INCLUDE_PATH . '/Game/ChroniclesNatarUnits.php';
require INCLUDE_PATH . '/Model/InstallerModel.php';
require INCLUDE_PATH . '/Model/OasesModel.php';
require INCLUDE_PATH . '/Core/Config.php';
require INCLUDE_PATH . '/functions.general.php';

function check($condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$mode = $argv[1] ?? 'CHRONICLES_WAR';
$preset = foiaRoundPreset($mode);
define('CHRONICLES_WAR', $mode === 'CHRONICLES_WAR');
define('MAP_SIZE', $preset['map_radius']);
Game\Formulas::load();
$game = (object)['speed' => 1, 'extra_training_time_multiplier' => 1,
    'useNanoseconds' => false, 'useMilSeconds' => false];
$configProperty = new ReflectionProperty(Core\Config::class, '_self');
$configProperty->setAccessible(true);
$configProperty->setValue(null, (object)['game' => $game]);

if (!CHRONICLES_WAR) {
    check($preset === ['map_radius' => 50, 'speed' => null], 'O preset clássico mudou.');
    check(Game\Formulas::getDistance(['x' => -50, 'y' => 0], ['x' => 50, 'y' => 0]) === 1.0,
        'O mapa clássico deve conectar as bordas.');
    check(array_sum(Game\Formulas::uTrainingCost(41, false, 3)) === 400, 'O custo clássico mudou.');
    check(Game\Formulas::uTrainingTime(41, 1, 0, [0, 0], 1, 0, 1, 3) === 1, 'O tempo clássico mudou.');
    echo "Preset, distância e treinamento clássicos verificados.\n";
    exit;
}

check($preset === ['map_radius' => 35, 'speed' => 10, 'movement_speed' => 3], 'Preset inesperado.');
check(Game\Formulas::getDistance(['x' => -35, 'y' => 0], ['x' => 35, 'y' => 0]) === 70.0,
    'A marcha atravessou a borda.');
check(Game\Formulas::getProtectionBasicTime(PHP_INT_MAX) === 7200, 'Proteção com duração incorreta.');
check(Game\Formulas::getProtectionExtendTime(0) === 0, 'Proteção extensível.');

$totals = [340, 520, 770, 360, 1600, 2220, 2700, 2900, 130000, 23900];
$times = [1400, 1800, 2500, 1500, 3600, 4200, 5200, 8500, 80000, 25000];
$carrying = [35, 45, 30, 0, 80, 70, 0, 0, 0, 3000];
foreach ($totals as $index => $total) {
    $unit = $index + 41;
    $cost = Game\Formulas::uTrainingCost($unit, false, 3);
    check(array_sum($cost) === $total, "Custo incorreto para a unidade $unit.");
    check(Game\Formulas::uCarry($unit, 3) === $carrying[$index], "Capacidade de saque incorreta para a unidade $unit.");
    check(Game\Formulas::uTrainingCost($unit, true, 3) === array_map(static function ($resource) {
        return $resource * 3;
    }, $cost), "Custo de edifício grande incorreto para a unidade $unit.");
    foreach ([1, 3, 10] as $speed) {
        $game->speed = $speed;
        $time = Game\Formulas::uTrainingTime($unit, 1, 0, [0, 0], 1, 0, 1, 3);
        check($time === round($times[$index] / $speed), "Tempo incorreto para a unidade $unit a {$speed}×.");
    }
}
check(Game\Formulas::uTrainingCost(50, false, 3) === [5800, 6500, 5800, 5800], 'O custo foi sobrescrito.');
check(array_sum(Game\Formulas::uTrainingCost(41, false, 1)) === 400, 'O custo do NPC mudou.');
check(Game\Formulas::uTrainingTime(41, 1, 0, [0, 0], 1, 0, 1, 1) === 1, 'O tempo do NPC mudou.');
check(Game\Formulas::uTrainingCost(1, false, 3) === Game\Formulas::uTrainingCost(1), 'O custo romano mudou.');
check(Game\Formulas::uCarry(41, 1) === 0, 'A capacidade do NPC mudou.');
check(Game\Formulas::getEmbassyMembersCount(20) === 3, 'A Embaixada excede o limite do modo.');

$profile = Game\ChroniclesNatarUnits::class;
$roster = [];
foreach ([19, 20, 21, 25] as $building) {
    foreach ($profile::trainingUnits($building) as $unit) {
        $roster[] = $unit;
        $path = dirname(__DIR__) . "/main_script/copyable/public/img/chronicles/natars/$unit.png";
        check(is_file($path) && getimagesize($path)['mime'] === 'image/png', "Arte ausente ou inválida: $unit.");
        $requirements = $profile::requirements($unit);
        check(Game\Formulas::uResearchPreRequests(5, unitIdToNr($unit), 3) === $requirements,
            "Academia e treinamento discordam para a unidade $unit.");
        foreach ($requirements as $gid => $requiredLevel) {
            $levels = $requirements;
            --$levels[$gid];
            $missing = $profile::trainingRequirements($unit, $building, 20, static function ($bid) use ($levels) {
                return $levels[$bid] ?? 0;
            });
            check($missing === [$gid => $requiredLevel], "Unidade $unit liberada abaixo do nível exigido.");
        }
    }
}
check($roster === range(41, 50), 'Unidades duplicadas ou sem edifício de treino.');
$academyAt20 = static function ($gid) { return $gid === 22 ? 20 : 0; };
check($profile::trainingRequirements(49, 25, 14, $academyAt20) === [25 => 15], 'Requisito imperial ausente.');
check($profile::trainingRequirements(50, 25, 9, $academyAt20) === [25 => 10], 'Requisito de expansão ausente.');
check($profile::trainingRequirements(49, 25, 15, $academyAt20) === [], 'Imperador bloqueado no nível exigido.');
check(Game\Formulas::uResearchPreRequests(5, 7, 1) === [], 'Requisitos do NPC mudaram.');

foreach ([10002, 123456, 2000000000] as $seed) {
    mt_srand($seed);
    $installer = new Model\InstallerModel();
    $installer->mapToArray();
    $installer->createRestOfTheMap();
    check(count($installer->map) === 5041, 'Quantidade incorreta de células.');
    $quadrantCells = $quadrantOases = array_fill(0, 4, 0);
    foreach ($installer->map as $id => $tile) {
        $radius = max(abs($tile['x']), abs($tile['y']));
        check($radius <= 35, 'Célula fora do mapa.');
        check(Game\Formulas::xy2kid($tile['x'], $tile['y']) === $id, 'Conversão incorreta de coordenadas.');
        $quadrant = ($tile['x'] < 0 ? 1 : 0) + ($tile['y'] < 0 ? 2 : 0);
        if ($radius > 4) ++$quadrantCells[$quadrant];
        if ($tile['oasistype']) {
            check(!$tile['fieldtype'], 'Oásis ocupa um terreno de aldeia.');
            $animals = array_sum($tile['nature']);
            check($animals >= 2 && $animals <= 5, 'Fauna inicial fora da faixa esperada.');
            if ($radius > 4) ++$quadrantOases[$quadrant];
        }
    }
    foreach ($quadrantCells as $quadrant => $tiles) {
        check($quadrantOases[$quadrant] >= ceil($tiles * 0.15), 'Quadrante com poucos oásis.');
    }
    check($installer->map[Game\Formulas::xy2kid(0, 0)]['fieldtype'] === 1, 'Centro indisponível.');
    check($installer->map[Game\Formulas::xy2kid(1, 0)]['fieldtype'] === 3, 'Posição administrativa indisponível.');
    if (isset($previous)) check($previous !== $installer->map, 'Sementes geraram o mesmo mapa.');
    $previous = $installer->map;
    mt_srand($seed);
    $repeat = new Model\InstallerModel();
    $repeat->mapToArray();
    $repeat->createRestOfTheMap();
    check($repeat->map === $previous, 'Mapa instável para a mesma semente.');
}
echo "Preset, proteção, distância, treinamento natariano e geração de mapas verificados.\n";
