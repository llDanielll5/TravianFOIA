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
$iconType = static function ($task) {
    if (preg_match('/^(?:field_|all_)([1-4])$/', $task['key'], $match)) {
        $resourceTypes = [1 => 'forest', 2 => 'clay', 3 => 'iron', 4 => 'crop'];
        return $resourceTypes[(int)$match[1]];
    }
    if (preg_match('/^building_(\d+)$/', $task['key'], $match)) {
        $types = [
            10 => 'storage', 11 => 'storage', 13 => 'iron', 15 => 'civic',
            16 => 'military', 17 => 'trade', 18 => 'civic', 19 => 'military',
            20 => 'military', 21 => 'iron', 22 => 'culture', 23 => 'hideout',
            24 => 'civic', 25 => 'civic',
        ];
        return $types[(int)$match[1]] ?? 'building';
    }
    $types = [
        'administration' => 'civic', 'wall' => 'military', 'loyalty' => 'civic',
        'pop' => 'people', 'cp' => 'culture', 'total_pop' => 'people',
        'cp_prod' => 'culture', 'celebration' => 'culture',
        'balanced' => 'crop', 'economy' => 'crop',
    ];
    return $types[$task['key']] ?? 'building';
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
            $icon = $iconType($task);
            ?>
            <li class="progress-task <?= $task['ready'] && $task['state'] !== 2 ? 'progress-task-ready' : ''; ?> <?= $task['state'] === 2 ? 'progress-task-claimed' : ''; ?>">
                <div class="progress-task-icon progress-task-icon-<?= $icon; ?>" aria-hidden="true">
                    <svg viewBox="0 0 64 64" focusable="false">
                        <?php if ($icon === 'forest'): ?>
                            <path d="M32 7 15 31h10L12 45h16v12h8V45h16L39 31h10z" fill="#39734a"/>
                            <path d="M29 43h6v14h-6z" fill="#795236"/>
                            <circle cx="18" cy="18" r="3" fill="#75a65e"/>
                        <?php elseif ($icon === 'crop'): ?>
                            <path d="M31 55V17m0 15L19 23m12 18 13-10M31 27l9-10M24 55h16" fill="none" stroke="#8a672d" stroke-linecap="round" stroke-width="4"/>
                            <path d="M19 23c7-1 11 2 12 9-7 1-11-2-12-9m13 18c1-7 5-10 12-10-1 7-5 10-12 10M40 17c0 6-3 10-9 11 0-6 3-10 9-11" fill="#d2a93d"/>
                        <?php elseif ($icon === 'clay' || $icon === 'iron'): ?>
                            <path d="m9 45 12-23 13 8 10-16 12 25-8 12H18z" fill="<?= $icon === 'iron' ? '#65717a' : '#a66c4e'; ?>"/>
                            <path d="m21 22 7 9m16-17 3 12M18 45h29" fill="none" stroke="#d8c6a5" stroke-linecap="round" stroke-width="3"/>
                            <?php if ($icon === 'iron'): ?><path d="m27 16 11 5-6 6-10-5z" fill="#d3d9d9"/><?php endif; ?>
                        <?php elseif ($icon === 'people'): ?>
                            <circle cx="24" cy="23" r="8" fill="#bd8352"/>
                            <circle cx="43" cy="25" r="7" fill="#e0b68a"/>
                            <path d="M9 53c1-12 6-18 15-18s14 6 15 18zm26 0c1-10 4-15 10-15s10 5 11 15z" fill="#55718b"/>
                        <?php elseif ($icon === 'culture'): ?>
                            <path d="m32 7 6 17 18 1-14 11 5 18-15-10-15 10 5-18L8 25l18-1z" fill="#d1a947"/>
                            <circle cx="32" cy="33" r="6" fill="#fff0b8"/>
                        <?php elseif ($icon === 'military'): ?>
                            <path d="M32 8 52 16v14c0 13-8 21-20 27C20 51 12 43 12 30V16z" fill="#607653"/>
                            <path d="M32 16v31m-9-21 9 8 10-13" fill="none" stroke="#f3e5bd" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
                        <?php elseif ($icon === 'trade'): ?>
                            <path d="M13 18h35l-5 25H19z" fill="#a77643"/>
                            <path d="M10 13h8l5 31h22m-24-20h24" fill="none" stroke="#634c32" stroke-linecap="round" stroke-width="4"/>
                            <circle cx="25" cy="51" r="4" fill="#634c32"/><circle cx="43" cy="51" r="4" fill="#634c32"/>
                        <?php elseif ($icon === 'hideout'): ?>
                            <path d="M7 47 21 24l11 8 12-19 13 34-8 8H15z" fill="#877c69"/>
                            <ellipse cx="34" cy="43" rx="12" ry="7" fill="#4a3e34"/>
                            <path d="M22 44c3 7 20 7 24 0" fill="none" stroke="#c1aa84" stroke-width="3"/>
                        <?php elseif ($icon === 'storage'): ?>
                            <path d="m9 26 23-16 23 16v30H9z" fill="#a66f3d"/>
                            <path d="M6 27 32 8l26 19-4 5-22-16L10 32z" fill="#704d32"/>
                            <path d="M24 36h16v20H24z" fill="#e2c48c"/><path d="M31 36v20" stroke="#96734d" stroke-width="2"/>
                        <?php else: ?>
                            <path d="m9 27 23-17 23 17v29H9z" fill="#78905c"/>
                            <path d="M6 28 32 8l26 20-4 5-22-17L10 33z" fill="#566d45"/>
                            <path d="M26 39h12v17H26z" fill="#e4d1a8"/>
                        <?php endif; ?>
                    </svg>
                </div>
                <div class="progress-task-content">
                    <?php if (!$detail): ?>
                        <a class="progress-task-name" href="<?= $escape($url); ?>"><?= $escape($label($task)); ?></a>
                    <?php else: ?>
                        <strong class="progress-task-name"><?= $escape($label($task)); ?></strong>
                    <?php endif; ?>
                </div>
                <?php if ($task['state'] !== 2): ?>
                    <div class="progress-task-rewards" aria-label="<?= $escape(number_format_x($resources) . ' de cada recurso e ' . number_format_x($xp) . ' pontos de experiência'); ?>">
                        <span class="progress-task-reward progress-task-reward-resources" title="<?= $escape(number_format_x($resources) . ' de cada recurso'); ?>">
                            <span class="progress-task-reward-icon progress-task-reward-icon-resource" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                            <span><?= number_format_x($resources); ?></span>
                        </span>
                        <span class="progress-task-reward progress-task-reward-xp" title="<?= $escape(number_format_x($xp) . ' pontos de experiência'); ?>">
                            <span class="progress-task-reward-icon progress-task-reward-icon-xp" aria-hidden="true">★</span>
                            <span><?= number_format_x($xp); ?></span>
                        </span>
                    </div>
                <?php endif; ?>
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
