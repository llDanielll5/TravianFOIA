<?php

use Model\ProgressTasks;

$escape = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
$title = static function ($task) {
    return is_int($task['title']) ? T('Buildings', $task['title'] . '.title') : $task['title'];
};
$label = static function ($task) use ($title) {
    $name = $title($task);
    if (is_int($task['title']) || in_array($task['key'], ['administration', 'wall', 'balanced', 'economy'], true)
        || strpos($task['key'], 'field_') === 0 || strpos($task['key'], 'all_') === 0) {
        return $name . ' · nível ' . $task['target'];
    }
    if (in_array($task['key'], ['pop', 'cp', 'total_pop', 'cp_prod'], true)) {
        return $name . ': ' . number_format_x($task['target']);
    }
    return $name;
};
$assetBase = '/gpack/29c89d54/mainPage/img_ltr/';
$assetRoot = dirname(__DIR__, 5) . '/sections';
$tribe = [1 => 'roman', 2 => 'teuton', 3 => 'gaul', 6 => 'egyptian', 7 => 'hun'][$vars['race']] ?? 'roman';
$illustration = static function ($task) use ($assetBase, $assetRoot, $tribe, $vars) {
    $key = $task['key'];
    if (preg_match('/^(?:field_|all_)([1-4])$/', $key, $match)) {
        return $assetBase . 'scenes/Tasks/type/g' . $match[1] . '_group.jpg';
    }
    if (is_int($task['title']) || in_array($key, ['administration', 'wall', 'celebration'], true)) {
        $gid = is_int($task['title']) ? $task['title'] : ['administration' => 25, 'wall' => 31, 'celebration' => 24][$key];
        $art = \Game\Buildings\NatarianBuildingArt::url($vars['race'], $gid, 'upgrade');
        if ($art !== null) return $art;
        foreach ([$tribe, 'roman'] as $artTribe) {
            $path = $assetBase . "g/upgradeView/buildingIllustrations/$artTribe/g$gid.png";
            if (is_file($assetRoot . $path)) return $path;
        }
    }
    $type = [
        'pop' => 'population', 'total_pop' => 'population', 'cp' => 'culture',
        'cp_prod' => 'culture', 'loyalty' => 'loyalty', 'balanced' => 'oneEachResource',
        'economy' => 'allResources',
    ][$key] ?? 'culture';
    return $assetBase . "scenes/Tasks/type/{$type}_group.jpg";
};
$detail = $vars['detail'];
$groups = $vars['groups'];
$cards = [];
if (isset($groups[$detail])) {
    $cards = $groups[$detail];
} else {
    $detail = '';
    foreach ($groups as $tasks) {
        $next = end($tasks);
        foreach ($tasks as $task) {
            if ($task['state'] !== 2) {
                $next = $task;
                break;
            }
        }
        $cards[] = $next;
    }
    $priority = static function ($task) { return $task['state'] === 2 ? 2 : ($task['ready'] ? 0 : 1); };
    usort($cards, static function ($a, $b) use ($priority) { return $priority($a) <=> $priority($b); });
}
$pageSize = 7;
$pages = $detail ? 1 : max(1, (int)ceil(count($cards) / $pageSize));
$page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
if (!$detail) $cards = array_slice($cards, ($page - 1) * $pageSize, $pageSize);
?>
<section class="progress-tasks" aria-label="Tarefas de progresso">
    <nav class="progress-tasks-tabs" aria-label="Escopo das tarefas">
        <a href="/tasks.php?scope=village" <?= !$vars['general'] ? 'aria-current="page"' : ''; ?>><?= $escape($vars['villageName']); ?></a>
        <a href="/tasks.php?scope=general" <?= $vars['general'] ? 'aria-current="page"' : ''; ?>>Tarefas gerais</a>
    </nav>
    <?php if ($vars['notice']): ?>
        <p class="progress-tasks-notice" role="status"><?= $escape($vars['notice']); ?></p>
    <?php endif; ?>
    <?php if ($detail): ?>
        <a class="progress-tasks-back" href="<?= $escape($vars['baseUrl']); ?>">← Voltar à visão geral</a>
        <h2><?= $escape($title($cards[0])); ?></h2>
    <?php endif; ?>
    <?php if (!$cards): ?>
        <p class="progress-tasks-empty">Todas as tarefas deste grupo foram recolhidas.</p>
    <?php endif; ?>
    <ul class="progress-task-list">
        <?php foreach ($cards as $task): ?>
            <?php
            $url = $vars['baseUrl'] . '&task=' . rawurlencode($task['key']);
            [$resources, $xp] = ProgressTasks::reward($task, $vars['heroLevel']);
            $progress = $task['ready'] ? $task['required'] : min($task['current'], $task['required']);
            $art = $illustration($task);
            ?>
            <li class="progress-task <?= $task['ready'] && $task['state'] !== 2 ? 'progress-task-ready' : ''; ?> <?= $task['state'] === 2 ? 'progress-task-claimed' : ''; ?>">
                <div class="progress-task-art" aria-hidden="true">
                    <img src="<?= $escape($art); ?>" alt="" width="88" height="72">
                </div>
                <div class="progress-task-content">
                    <?php if (!$detail): ?>
                        <a class="progress-task-name" href="<?= $escape($url); ?>"><?= $escape($label($task)); ?></a>
                    <?php else: ?>
                        <strong class="progress-task-name"><?= $escape($label($task)); ?></strong>
                    <?php endif; ?>
                    <?php if ($detail): ?>
                        <span class="progress-task-description"><?= $escape($task['description']); ?></span>
                    <?php endif; ?>
                    <?php if ($task['state'] !== 2): ?>
                        <div class="progress-task-rewards">
                            <span title="Madeira, barro, ferro e cereal">+<?= number_format_x($resources); ?> de cada recurso</span>
                            <span>+<?= number_format_x($xp); ?> XP</span>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($task['state'] === 2): ?>
                    <span class="progress-task-status">Recolhida</span>
                <?php elseif ($task['ready'] && $vars['canClaim']): ?>
                    <form method="post" action="<?= $escape($detail ? $url : $vars['baseUrl']); ?>">
                        <input type="hidden" name="token" value="<?= $escape($vars['token']); ?>">
                        <input type="hidden" name="village" value="<?= $vars['kid']; ?>">
                        <input type="hidden" name="task" value="<?= $escape($task['key']); ?>">
                        <input type="hidden" name="target" value="<?= $task['target']; ?>">
                        <button type="submit">Recolher</button>
                    </form>
                <?php else: ?>
                    <div class="progress-task-meter">
                        <progress value="<?= $progress; ?>" max="<?= $task['required']; ?>" aria-label="<?= $escape($title($task)); ?>"></progress>
                        <span><?= number_format_x($progress); ?> / <?= number_format_x($task['required']); ?></span>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if ($pages > 1): ?>
        <nav class="progress-tasks-tabs progress-task-pages" aria-label="Páginas de tarefas">
            <?php for ($number = 1; $number <= $pages; ++$number): ?>
                <a href="<?= $escape($vars['baseUrl'] . '&page=' . $number); ?>" <?= $number === $page ? 'aria-current="page"' : ''; ?>><?= $number; ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
    <?php if (!$detail && $page === $pages): ?>
        <?php $nextHeroLevel = intdiv($vars['heroLevel'], 5) * 5 + 5; ?>
        <aside class="progress-hero-bonus" aria-label="Bônus de recompensas do herói">
            <div class="progress-hero-level">
                <span>Nível do herói</span>
                <strong><?= $vars['heroLevel']; ?></strong>
            </div>
            <div>
                <span>Bônus atual</span>
                <strong>+<?= ProgressTasks::heroBonus($vars['heroLevel']); ?>%</strong>
            </div>
            <div class="progress-hero-next">
                <span>Próximo bônus no nível <?= $nextHeroLevel; ?></span>
                <strong>+<?= ProgressTasks::heroBonus($nextHeroLevel); ?>%</strong>
            </div>
        </aside>
    <?php endif; ?>
</section>
