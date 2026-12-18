<?php $showAllTribes = count($vars['tribes']) > 3; ?>
<style>
    #vid .boxes-contents { color: #29241b; }
    #vid .vidSelect .kind button.vid {
        display: block;
        box-sizing: content-box;
        border: 0;
        background-color: transparent;
    }
    #vid .vidSelect .kind button.vid:focus-visible { outline: 2px solid #29241b; }
    #vid .all-tribes {
        height: auto;
        max-width: 100%;
    }
    #vid .all-tribes .kind {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        float: none;
        width: auto;
        margin-bottom: 12px;
    }
    #vid .all-tribes .kind button.vid {
        width: 88px;
        height: auto;
        min-height: 56px;
        border: 1px solid #aa9779;
        border-radius: 5px;
        background: #f6eddc;
        color: #29241b;
    }
    #vid .all-tribes .kind button.vid[aria-pressed="true"] {
        border-color: #875711;
        background-color: #ffe2a7;
    }
    #vid .all-tribes .kind img {
        display: block;
        width: 28px;
        height: 28px;
        object-fit: contain;
        margin: 0 auto 2px;
    }
    #vid .all-tribes .description-container {
        box-sizing: border-box;
        max-width: 100%;
        width: 436px;
        height: 252px;
    }
    #vid .all-tribes .bubble { display: none; }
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
                        <div class="vidSelect<?=$showAllTribes ? ' all-tribes' : '';?>">
                            <div class="kind">
                                <?php foreach ($vars['tribes'] as $tribe):
                                    $tribeName = htmlspecialchars(T("Global", "races." . $tribe), ENT_QUOTES, 'UTF-8'); ?>
                                    <button type="button" id="vid<?=$tribe;?>" data-tribe="<?=$tribe;?>"
                                            class="vid vid<?=$tribe;?><?=$tribe == $vars['vid'] ? " vid{$tribe}Active" : '';?>"
                                            aria-label="<?=$tribeName;?>"
                                            aria-pressed="<?=$tribe == $vars['vid'] ? 'true' : 'false';?>">
                                        <?php if ($showAllTribes): ?>
                                            <img src="img/tribes/v<?=$tribe;?>.png" alt="">
                                            <?=$tribeName;?>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="description-container">
                                <?php foreach ($vars['tribes'] as $tribe):
                                    $attributes = T($tribe >= 6 ? 'ActivationNew' : 'activation', "race{$tribe}_attributes");
                                    ?>
                                    <div class="description vid<?=$tribe;?> vid<?=$tribe;?>Highlight"
                                         data-tribe-description="<?=$tribe;?>"
                                         style="display: <?=$vars['vid'] == $tribe ? 'block' : 'none';?>;">
                                        <div class="bubble"></div>
                                        <div class="text">
                                            <div class="headline"><?=T("Global", "races." . $tribe);?></div>
                                            <div class="special"><?=T("activation", "attributes");?>:</div>
                                            <ul>
                                                <?php foreach ($attributes as $attribute): ?>
                                                    <li><?=$attribute;?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                        <?php if ($tribe <= 3): ?>
                                            <div class="avatar vid<?=$tribe;?>"></div>
                                        <?php endif; ?>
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
