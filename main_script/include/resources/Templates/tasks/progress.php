<?php

use Model\ProgressTasks;

$escape = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
$title = static function ($task) {
    return is_int($task['title']) ? T('Buildings', $task['title'] . '.title') : $task['title'];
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
    <div class="progress-tasks-rewards">
        <strong>Herói nível <?= $vars['heroLevel']; ?></strong>
        <span>Recompensas +<?= ProgressTasks::heroBonus($vars['heroLevel']); ?>%</span>
    </div>
    <?php if (!$cards): ?>
        <p>Todas as tarefas deste grupo foram recolhidas.</p>
    <?php endif; ?>
    <ul class="progress-task-list">
        <?php foreach ($cards as $task): ?>
            <?php
            $url = $vars['baseUrl'] . '&task=' . rawurlencode($task['key']);
            [$resources, $xp] = ProgressTasks::reward($task, $vars['heroLevel']);
            $progress = $task['ready'] ? $task['required'] : min($task['current'], $task['required']);
            ?>
            <li class="progress-task <?= $task['ready'] && $task['state'] !== 2 ? 'progress-task-ready' : ''; ?>">
                <div>
                    <?php if (!$detail): ?>
                        <a class="progress-task-name" href="<?= $escape($url); ?>"><?= $escape($title($task)); ?></a>
                    <?php endif; ?>
                    <p><?= $escape($task['description']); ?></p>
                    <?php if ($task['state'] !== 2): ?>
                        <small><?= number_format_x($resources); ?> de cada recurso · <?= number_format_x($xp); ?> XP</small>
                    <?php endif; ?>
                </div>
                <?php if ($task['state'] === 2): ?>
                    <span>Recolhida</span>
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
</section>
