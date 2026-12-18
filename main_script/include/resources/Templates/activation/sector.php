<style>
    #sector .boxes-contents { color: #29241b; }
</style>
<div id="sector">
    <form method="post" action="activate.php?page=sector">
        <div class="ffBug"></div>

        <div class="greenbox boxVidInfo">
            <div class="greenbox-top"></div>
            <div class="greenbox-content">
                <?=$vars['vidSelected'];?>
                <div class="changeVid"><a href="activate.php?page=vid"><?=T("activation", "changeVid");?></a></div>
            </div>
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
                    <div class="sectorDescription"><?=T("activation", "sectorDescription");?></div>
                    <div class="sectorSelect">
                        <div class="map">
                            <div id="nw" class="sector nw a">
                                <div class="highlight "></div>
                            </div>
                            <div id="ne" class="sector ne a">
                                <div class="highlight active"></div>
                            </div>
                            <div id="sw" class="sector sw a">
                                <div class="highlight "></div>
                            </div>
                            <div id="se" class="sector se a">
                                <div class="highlight "></div>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="start">
                            <div class="center">
                                <select name="sector">
                                    <option value="nw"><?=T("activation", "sector_nw");?></option>
                                    <option value="ne" selected><?=T("activation", "sector_ne");?></option>
                                    <option value="sw"><?=T("activation", "sector_sw");?></option>
                                    <option value="se"><?=T("activation", "sector_se");?></option>
                                </select>
                            </div>
                        </div>
                        <div class="buttonContainer">
                            <button type="submit" value="submitSector" name="s1" id="submitSector" class="green ">
                                <div class="button-container addHoverClick">
                                    <div class="button-background">
                                        <div class="buttonStart">
                                            <div class="buttonEnd">
                                                <div class="buttonMiddle"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="button-content"><?=T("activation", "submitSector");?></div>
                                </div>
                            </button>
                        </div>
                        <div class="clear"></div>
                    </div>
                    <div class="avatar vid<?=$vars['vid'];?>"></div>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    (() => {
        const form = document.querySelector('#sector form');
        const select = form.elements.sector;
        const regions = form.querySelectorAll('.map .sector');

        const updateMap = () => regions.forEach(region => {
            region.querySelector('.highlight').classList.toggle('active', region.id === select.value);
        });

        regions.forEach(region => region.addEventListener('click', () => {
            select.value = region.id;
            updateMap();
        }));
        select.addEventListener('change', updateMap);
        updateMap();
    })();
</script>
<div class="clear"></div>