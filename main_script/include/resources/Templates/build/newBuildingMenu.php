<?php
$categories = [
    1 => ['infrastructure', $vars['InfrastructureTab']],
    2 => ['military', $vars['MilitaryTab']],
    3 => ['resources', $vars['ResourcesTab']],
];
?>
<nav id="constructionCategories" class="construction-tabs" aria-label="<?=T('Buildings', 'constructionCategories', 'Building categories');?>">
    <?php foreach ($categories as $category => [$name, $tab]): ?>
        <a id="<?=$tab['id'];?>" class="construction-tab tabItem <?=$name;?>"
           href="build.php?id=<?=$vars['selectedId'];?>&amp;category=<?=$category;?>"
           <?=$vars['activeTab'] === $category ? 'aria-current="page"' : '';?>>
            <?=$tab['text'];?>
        </a>
    <?php endforeach; ?>
</nav>
<script>
    jQuery('#constructionCategories .construction-tab').on('click', function () {
        const text = this.textContent.trim();
        jQuery(window).trigger('tabClicked', [this, {
            "class": this.className,
            "title": text,
            "target": false,
            "id": this.id,
            "href": this.getAttribute('href'),
            "onclick": false,
            "enabled": true,
            "text": text,
            "dialog": false,
            "plusDialog": false,
            "goldclubDialog": false,
            "containerId": "",
            "buttonIdentifier": this.id
        }]);
    });
</script>
