<?php
$portraits = [
    1 => ['roman', 1, 1],
    2 => ['teuton', 1, 11],
    3 => ['gaul', 1, 21],
    5 => [null, null, 41],
    6 => ['egyptian', 1, 51],
    7 => ['hun', 2, 62],
];
$artRoot = rtrim(get_gpack_cdn_base_url(), '/') . '/29c89d54/mainPage/img_ltr';
$unitArtRoot = rtrim(get_gpack_cdn_base_url(), '/') . '/3f73c13f/mainPage/img_ltr/units';
$portraitArt = static function ($tribe) use ($portraits, $unitArtRoot) {
    [$folder, $number] = $portraits[$tribe];
    return $tribe === 5 ? 'img/chronicles/natars/41.png' : "$unitArtRoot/$folder/full/u$number.png";
};
$avatarFrames = [3 => 0, 2 => 25, 1 => 50, 6 => 75, 7 => 100];
$compactIconOffsets = [3 => 48, 1 => 198, 2 => 348];
$compact = count($vars['tribes']) === 3;
$escape = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
?>
<style>
    #vid .boxes-contents { color: #29241b; }
    #vid .vidSelect .kind button.vid:focus-visible { outline: 2px solid #29241b; }
    #vid .all-tribes {
        height: auto;
        max-width: 100%;
    }
    #vid .all-tribes .kind {
        display: grid;
        grid-template-columns: repeat(var(--tribe-count), minmax(0, 1fr));
        gap: 6px;
        float: none;
        width: auto;
        margin-bottom: 12px;
    }
    #vid .all-tribes .kind button.vid {
        display: grid;
        justify-items: center;
        align-content: center;
        gap: 4px;
        width: auto;
        height: auto;
        min-width: 0;
        min-height: 70px;
        padding: 5px 2px;
        border: 1px solid #aa9779;
        border-radius: 5px;
        background: #f6eddc;
        color: #29241b;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    #vid .all-tribes .kind button.vid[aria-pressed="true"] {
        border-color: #875711;
        background-color: #ffe2a7;
    }
    #vid .tribe-icon {
        width: 34px;
        height: 34px;
        overflow: hidden;
    }
    #vid .tribe-icon-selection {
        background-image: var(--tribe-icon);
        background-size: 100% 200%;
        background-position: center bottom;
    }
    #vid button.vid:hover .tribe-icon-selection,
    #vid button.vid[aria-pressed="true"] .tribe-icon-selection {
        background-position: center top;
    }
    #vid .tribe-icon-compact {
        background-image: var(--volk-icons);
        background-size: 50px auto;
        background-position: -8px calc(-1px * var(--icon-y));
    }
    #vid button.vid:hover .tribe-icon-compact {
        background-position: -8px calc(-1px * var(--icon-y) - 50px);
    }
    #vid button.vid[aria-pressed="true"] .tribe-icon-compact {
        background-position: -8px calc(-1px * var(--icon-y) - 100px);
    }
    #vid .tribe-icon img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    #vid .tribe-icon-natar img {
        height: auto;
        transform: scale(2.4);
        transform-origin: 49% 5%;
    }
    #vid .all-tribes .description-container {
        box-sizing: border-box;
        float: none;
        width: 100%;
        height: auto;
        padding: 14px;
        border: 1px solid #bbad92;
        border-radius: 5px;
        background-color: #f8f5ec;
        background-size: cover;
    }
    #vid .description-container .description {
        height: auto;
    }
    #vid .tribe-showcase {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(72px, 34%);
        align-items: center;
        gap: 8px;
        min-height: 225px;
    }
    #vid .tribe-showcase .text { width: auto; }
    #vid .tribe-showcase .headline { margin-bottom: 2px; }
    #vid .tribe-caption { display: flex; align-items: center; gap: 9px; margin-bottom: 7px; }
    #vid .tribe-avatar {
        display: block;
        flex: 0 0 48px;
        height: 55px;
        overflow: hidden;
        background-image: var(--tribe-avatars);
        background-size: 100% 500%;
        background-position: center var(--avatar-frame);
    }
    #vid .tribe-avatar.tribe-icon-natar { background-image: none; }
    #vid .tribe-showcase > img {
        display: block;
        width: 100%;
        height: 230px;
        object-fit: contain;
        object-position: center bottom;
    }
    @media (max-width: 560px) {
        #vid .all-tribes .kind { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        #vid .tribe-showcase > img { height: 185px; }
    }
</style>
<div id="vid">
    <div class="ffBug"></div>
    <div class="greenbox boxVidInfo ">
        <div class="greenbox-top"></div>
        <div class="greenbox-content"><?=T("activation", "thanksForActivation");?></div>
        <div class="greenbox-bottom"></div>
        <div class="clear"></div>
    </div>
    <div class="boxes boxGrey boxesColor gray">
        <div class="boxes-tl"></div>
        <div class="boxes-tr"></div>
        <div class="boxes-tc"></div>
        <div class="boxes-ml"></div>
        <div class="boxes-mr"></div>
        <div class="boxes-mc"></div>
        <div class="boxes-bl"></div>
        <div class="boxes-br"></div>
        <div class="boxes-bc"></div>
        <div class="boxes-contents cf">
            <div class="content">
                <form method="post" action="activate.php?page=vid">
                    <input type="hidden" name="vid" value="<?=$vars['vid'];?>">

                    <div class="container">
                        <div class="vidDescription"><?=T("activation", "pleaseChooseATribe");?>
                            <br><?=T("activation", "vidDescription");?></div>
                        <div class="vidSelect all-tribes" style="--tribe-count: <?= count($vars['tribes']); ?>; --tribe-avatars: url('<?= $escape($artRoot); ?>/activate/avatars-ltr.png'); --volk-icons: url('<?= $escape($artRoot); ?>/activate/volkIcon-ltr.png');">
                            <div class="kind">
                                <?php foreach ($vars['tribes'] as $tribe):
                                    $tribeName = $escape(T("Global", "races." . $tribe)); ?>
                                    <button type="button" id="vid<?=$tribe;?>" data-tribe="<?=$tribe;?>"
                                            class="vid vid<?=$tribe;?><?=$tribe == $vars['vid'] ? " vid{$tribe}Active" : '';?>"
                                            aria-label="<?=$tribeName;?>"
                                            aria-pressed="<?=$tribe == $vars['vid'] ? 'true' : 'false';?>">
                                        <?php if ($tribe === 5): ?>
                                            <span class="tribe-icon tribe-icon-natar">
                                                <img src="<?= $escape($portraitArt($tribe)); ?>" alt="">
                                            </span>
                                        <?php elseif ($compact): ?>
                                            <span class="tribe-icon tribe-icon-compact" aria-hidden="true" style="--icon-y: <?= $compactIconOffsets[$tribe]; ?>;"></span>
                                        <?php else: ?>
                                            <span class="tribe-icon tribe-icon-selection" aria-hidden="true" style="--tribe-icon: url('<?= $escape($artRoot); ?>/activate/tribeSelection/tribe<?= $tribe; ?>.png');"></span>
                                        <?php endif; ?>
                                        <span><?= $tribeName; ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="description-container">
                                <?php foreach ($vars['tribes'] as $tribe):
                                    $attributes = T($tribe >= 5 ? 'ActivationNew' : 'activation', "race{$tribe}_attributes", []);
                                    $unitName = $escape(T('ActivationNew', "portrait_$tribe", T('Troops', $portraits[$tribe][2] . '.title')));
                                    ?>
                                    <div class="description vid<?=$tribe;?> vid<?=$tribe;?>Highlight"
                                         data-tribe-description="<?=$tribe;?>"
                                         style="display: <?=$vars['vid'] == $tribe ? 'block' : 'none';?>;">
                                        <div class="tribe-showcase">
                                            <div class="text">
                                                <div class="tribe-caption">
                                                    <?php if ($tribe === 5): ?>
                                                        <span class="tribe-avatar tribe-icon tribe-icon-natar">
                                                            <img src="<?= $escape($portraitArt($tribe)); ?>" alt="">
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="tribe-avatar" aria-hidden="true" style="--avatar-frame: <?= $avatarFrames[$tribe]; ?>%;"></span>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="headline"><?= $escape(T("Global", "races." . $tribe)); ?></div>
                                                    </div>
                                                </div>
                                                <div class="special"><?=T("activation", "attributes");?>:</div>
                                                <ul>
                                                    <?php foreach ($attributes as $attribute): ?>
                                                        <li><?=$attribute;?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                            <img src="<?= $escape($portraitArt($tribe)); ?>" alt="<?= $unitName; ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="clear"></div>
                    <div class="submitButton">
                        <button type="submit" value="submitKind" name="s1" id="submitKind" class="green ">
                            <div class="button-container addHoverClick">
                                <div class="button-background">
                                    <div class="buttonStart">
                                        <div class="buttonEnd">
                                            <div class="buttonMiddle"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="button-content"><?=T("activation", "submitKind");?></div>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    (() => {
        const form = document.querySelector('#vid form');
        const buttons = form.querySelectorAll('[data-tribe]');
        const descriptions = form.querySelectorAll('[data-tribe-description]');

        buttons.forEach(button => button.addEventListener('click', () => {
            const tribe = button.dataset.tribe;
            form.elements.vid.value = tribe;
            buttons.forEach(option => {
                const selected = option === button;
                option.classList.toggle('vid' + option.dataset.tribe + 'Active', selected);
                option.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
            descriptions.forEach(description => {
                description.style.display = description.dataset.tribeDescription === tribe ? 'block' : 'none';
            });
        }));
    })();
</script>
