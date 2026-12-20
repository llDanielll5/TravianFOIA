<div id="questTodoListDialog" class="questWrapper questToDoList progress-tasks">
    <?php
    use Core\Session;
    use Core\Village;

    $data = \Model\Quest::getInstance()->getQuestData();
    $villageName = htmlspecialchars(Village::getInstance()->getName(), ENT_QUOTES, 'UTF-8');
    $renderQuestCategory = function ($category, $data) {
        if (!isset($data[$category])) {
            return;
        }

        $categoryData = $data[$category];
        echo '<section class="progress-task-category">';
        echo '<h3 class="progress-task-category-title">' . T("Quest", $category) .
            '<span>' . (int)$categoryData['questsCompleted'] . '/' . (int)$categoryData['questsTotal'] . '</span></h3>';
        echo '<ul class="progress-task-list">';
        foreach ($categoryData['quests'] as $quest) {
            $id = $quest['id'];
            $name = T("Quest", explode(".", $quest['name'])[1]);
            $isReward = $quest['stepType'] === 'reward';
            $progress = (int)round($quest['currentStep'] / max(1, $quest['stepCount']) * 100);
            $reward = isset(T("Quest", ".")[$id]['rewardDescription'])
                ? T("Quest", $id . ".rewardDescription")
                : '';
            $iconClass = strtolower($id);
            if (in_array($id, ['Battle_05', 'Battle_06', 'Battle_12', 'World_15'], true)) {
                $iconClass .= '_vid' . Session::getInstance()->getRace();
            }

            echo '<li class="progress-task' . ($isReward ? ' progress-task-ready' : '') .
                '" data-questId="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') .
                '" data-category="' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . '">';
            echo '<div class="questImage progress-task-icon"><img src="img/x.gif" class="enumerableElementsImage ' .
                htmlspecialchars($iconClass, ENT_QUOTES, 'UTF-8') . '" alt="' .
                htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '"></div>';
            echo '<div class="progress-task-content"><div class="progress-task-name">' .
                htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</div>';
            if ($reward !== '') {
                echo '<div class="progress-task-reward">' . $reward . '</div>';
            }
            echo '<div class="progress-task-progress"><progress value="' . (int)$quest['currentStep'] .
                '" max="' . max(1, (int)$quest['stepCount']) . '"></progress><span>' .
                $progress . '%</span></div></div>';
            if ($isReward) {
                echo '<button type="button" class="progress-task-claim" data-quest-id="' .
                    htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '">' . T("Quest", "collectReward") . '</button>';
            } else {
                echo '<button type="button" class="progress-task-open">' . T("Quest", "viewTask") . '</button>';
            }
            echo '</li>';
        }
        if (!$categoryData['quests']) {
            echo '<li class="progress-tasks-empty">' . T("Quest", "noTasks") . '</li>';
        }
        echo '</ul></section>';
    };
    $villageTabTitle = sprintf(T("Quest", "villageTasks"), $villageName);
    ?>
    <nav class="progress-tasks-tabs" role="tablist" aria-label="<?= T("Quest", "taskList"); ?>">
        <button type="button" role="tab" id="progress-village-tab" aria-controls="progress-village-panel"
                aria-selected="true"><?= $villageTabTitle; ?></button>
        <button type="button" role="tab" id="progress-general-tab" aria-controls="progress-general-panel"
                aria-selected="false"><?= T("Quest", "generalTasks"); ?></button>
    </nav>
    <div class="progress-tasks-panel" id="progress-village-panel" role="tabpanel"
         aria-labelledby="progress-village-tab">
        <?php $renderQuestCategory('economy', $data); ?>
    </div>
    <div class="progress-tasks-panel" id="progress-general-panel" role="tabpanel"
         aria-labelledby="progress-general-tab" hidden>
        <?php $renderQuestCategory('battle', $data); ?>
        <?php $renderQuestCategory('world', $data); ?>
    </div>
    <script type="text/javascript">
        jQuery(function() {
            var $dialog = jQuery('#questTodoListDialog');
            Travian.Game.Quest.bindListDelegation($dialog.find('li[data-questid]'));
            $dialog.find('.progress-tasks-tabs [role="tab"]').on('click', function() {
                var $tab = jQuery(this);
                $dialog.find('.progress-tasks-tabs [role="tab"]').attr('aria-selected', 'false');
                $tab.attr('aria-selected', 'true');
                $dialog.find('.progress-tasks-panel').prop('hidden', true);
                $dialog.find('#' + $tab.attr('aria-controls')).prop('hidden', false);
            });
            $dialog.find('.progress-task-claim').on('click', function(event) {
                event.stopPropagation();
                Travian.Game.Quest.rewardButtonClick(jQuery(this).data('quest-id'));
            });
        });
    </script>
</div>
