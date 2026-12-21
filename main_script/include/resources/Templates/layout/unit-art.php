<?php
$unitPack = htmlspecialchars(rtrim(get_gpack_cdn_base_url(), '/') . '/3f73c13f/mainPage/img_ltr/units', ENT_QUOTES, 'UTF-8');
$unitFolders = [1 => 'roman', 11 => 'teuton', 21 => 'gaul', 51 => 'egyptian', 61 => 'hun'];
?>
<style>
    <?php foreach ($unitFolders as $firstUnit => $folder): ?>
        <?php for ($number = 1; $number <= 10; ++$number): $id = $firstUnit + $number - 1; ?>
            img.unitSection.u<?= $id ?>Section { background-image: url('<?= $unitPack ?>/<?= $folder ?>/section/u<?= $number ?>.png'); }
            img.unitBig.u<?= $id ?>Big { background-image: url('<?= $unitPack ?>/<?= $folder ?>/full/u<?= $number ?>.png'); }
        <?php endfor; ?>
    <?php endforeach; ?>
    <?php if (defined('CHRONICLES_WAR') && CHRONICLES_WAR): ?>
        <?php for ($id = 41; $id <= 50; ++$id): ?>
            img.unitSection.u<?= $id ?>Section {
                width: 140px;
                height: 140px;
                background: url('/img/chronicles/natars/<?= $id ?>.png') center top / auto <?= in_array($id, [44, 47, 48], true) ? '100%' : '135%' ?> no-repeat;
            }
            img.unitBig.u<?= $id ?>Big {
                width: min(340px, 75vw);
                height: min(450px, 65vh);
                background: url('/img/chronicles/natars/<?= $id ?>.png') center / contain no-repeat;
            }
        <?php endfor; ?>
    <?php endif; ?>
</style>
