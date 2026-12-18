<article class="buildingWrapper construction-card">
    <div class="construction-summary">
        <div class="construction-description">
            <h2><?=$vars['count'] > 1 ? $vars['count'] . '. ' : '';?><?=T('Buildings', $vars['itemId'] . '.title');?></h2>
            <div><?=T('Buildings', $vars['itemId'] . '.desc');?></div>
        </div>
        <a href="#" onclick="return Travian.Game.iPopup(<?=$vars['itemId'];?>,4);"
           class="construction-illustration"
           aria-label="<?=htmlspecialchars(T('Buildings', $vars['itemId'] . '.title'), ENT_QUOTES, 'UTF-8');?>">
            <?php if ($vars['illustration']): ?>
                <img src="<?=$vars['illustration'];?>" alt="" width="140" height="124">
            <?php else: ?>
                <img src="img/x.gif" alt="" class="big white g<?=$vars['itemId'];?>">
            <?php endif; ?>
        </a>
    </div>
    <div id="contract_building<?=$vars['itemId'];?>" class="contract contractNew contractWrapper construction-details">
        <div class="construction-costs" aria-label="<?=T('Global', 'General.cost');?>">
            <?php foreach ([0 => 'r1Big', 1 => 'r2Big', 2 => 'r3Big', 3 => 'r4Big'] as $index => $icon): ?>
                <span title="<?=T('Dorf1', 'production.resources.' . ($index + 1));?>">
                    <i class="<?=$icon;?>" aria-hidden="true"></i><?=number_format_x($vars['cost'][$index]);?>
                </span>
            <?php endforeach; ?>
            <span title="<?=T('Buildings', 'constructionCrop', 'Crop consumption');?>">
                <i class="cropConsumptionBig" aria-hidden="true"></i><?=$vars['freeCrop'];?>
            </span>
        </div>
        <div class="construction-effects">
            <span title="<?=T('Buildings', 'constructionCulturePoints', 'Culture points per day');?>">
                <i class="culturePoints_medium" aria-hidden="true"></i><?=number_format_x($vars['culturePoints']);?>
            </span>
            <span title="<?=T('Buildings', 'constructionPopulation', 'Population');?>">
                <i class="population_medium" aria-hidden="true"></i><?=number_format_x($vars['population']);?>
            </span>
            <?php if ($vars['capacity'] !== null): ?>
                <span title="<?=T('Buildings', 'constructionCapacity', 'Storage capacity');?>">
                    <i class="<?=in_array($vars['itemId'], [10, 38], true) ? 'warehouseCap_medium' : 'granaryCap_medium';?>" aria-hidden="true"></i>
                    <?=number_format_x($vars['capacity']);?>
                </span>
            <?php endif; ?>
        </div>
        <div class="construction-actions">
            <div class="contractLink"><?=$vars['contractLink'];?></div>
            <div class="construction-duration" title="<?=T('Global', 'General.duration');?>">
                <i class="clock_medium" aria-hidden="true"></i><?=$vars['timeInString'];?>
            </div>
            <?=$vars['npcButton'];?>
        </div>
    </div>
</article>
