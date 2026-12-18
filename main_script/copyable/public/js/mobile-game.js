(() => {
    const body = document.body;
    if (body.classList.contains('mobile-game')) {
        let changeAt;
        const updateVillageLight = () => {
            window.clearTimeout(changeAt);
            const now = new Date();
            const hour = now.getHours();
            body.classList.toggle('village-night', hour >= 18 || hour < 6);

            const next = new Date(now);
            if (hour >= 18) next.setDate(next.getDate() + 1);
            next.setHours(hour >= 6 && hour < 18 ? 18 : 6, 0, 0, 0);
            changeAt = window.setTimeout(updateVillageLight, next - now);
        };
        updateVillageLight();
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) updateVillageLight();
        });
    }

    const mobile = window.matchMedia('(max-width: 760px)');
    const controls = document.getElementById('mobileGameControls');
    const backdrop = document.getElementById('mobileGameBackdrop');
    const content = document.getElementById('content');
    const panels = {
        left: document.getElementById('sidebarBeforeContent'),
        right: document.getElementById('sidebarAfterContent'),
    };
    const account = document.getElementById('mobileAccount');
    const drawerItems = {
        outOfGame: account,
        goldSilver: account,
        servertime: account,
        sidebarBoxInfobox: panels.left,
        map_details: panels.left,
    };
    const accountItems = Object.entries(drawerItems).map(([id, destination]) => {
        const item = document.getElementById(id);
        if (!item) return null;
        const position = document.createComment(id);
        item.before(position);
        return {item, position, destination};
    }).filter(Boolean);
    const modernVillage = content.querySelector('[data-scene-width]');
    const villageWidth = body.classList.contains('village1') ? 500
        : Number(modernVillage?.dataset.sceneWidth) || (body.classList.contains('village2') ? 628 : 0);
    const mapImage = villageWidth && content.querySelector('img[usemap]');
    const map = mapImage && document.getElementById(mapImage.useMap.slice(1));
    const targets = map && document.createElement('div');
    let start;

    if (targets) {
        targets.className = 'mobile-only mobile-village-targets';
        map.querySelectorAll('area[href]').forEach(area => {
            const coordinates = area.coords.split(',').map(Number);
            const circle = area.shape === 'circle';
            const [x, y, radius] = coordinates;
            const points = circle ? [[x - radius, y - radius], [x + radius, y + radius]]
                : coordinates.filter((_, index) => index % 2 === 0)
                    .map((left, index) => [left, coordinates[index * 2 + 1]]);
            const left = Math.min(...points.map(point => point[0]));
            const top = Math.min(...points.map(point => point[1]));
            const width = Math.max(...points.map(point => point[0])) - left;
            const height = Math.max(...points.map(point => point[1])) - top;
            if (!width || !height) return;
            const link = document.createElement('a');
            link.href = area.href;
            link.setAttribute('aria-label', area.alt || area.title);
            link.style.left = left + 'px';
            link.style.top = top + 'px';
            link.style.width = width + 'px';
            link.style.height = height + 'px';
            link.style.clipPath = circle ? 'circle(50%)' : 'polygon('
                + points.map(([px, py]) => `${px - left}px ${py - top}px`).join(',') + ')';
            targets.append(link);
        });
    }

    const hero = document.querySelector('#heroImageButton img');
    if (hero && villageWidth) {
        const shortcut = document.createElement('a');
        shortcut.id = 'mobileHeroShortcut';
        shortcut.className = 'mobile-only';
        shortcut.href = 'hero.php';
        shortcut.setAttribute('aria-label', hero.closest('button').title.split('||')[0]);
        shortcut.append(hero.cloneNode());
        document.getElementById('bodyWrapper').append(shortcut);
    }

    function showPanel(side) {
        const open = mobile.matches && side ? side : '';
        if (open) {
            body.dataset.mobilePanel = open;
        } else {
            delete body.dataset.mobilePanel;
        }
        controls.querySelectorAll('[data-game-panel]').forEach(button => {
            button.setAttribute('aria-expanded', String(button.dataset.gamePanel === open));
        });
        Object.entries(panels).forEach(([name, panel]) => {
            panel.inert = mobile.matches && name !== open;
        });
        content.inert = Boolean(open);
    }

    function fitVillage() {
        if (mobile.matches && villageWidth) {
            const inset = body.classList.contains('village2') ? 16 : 0;
            const scale = Math.min(1, (document.documentElement.clientWidth - inset) / villageWidth);
            body.style.setProperty('--mobile-village-scale', scale);
            if (targets && mapImage.offsetParent) {
                mapImage.offsetParent.append(targets);
                targets.style.left = mapImage.offsetLeft + 'px';
                targets.style.top = mapImage.offsetTop + 'px';
            }
        }
    }

    function updateLayout() {
        accountItems.forEach(({item, position, destination}) => {
            if (!mobile.matches) position.after(item);
            else if (item.id === 'sidebarBoxInfobox') account.after(item);
            else destination.append(item);
        });
        start = null;
        showPanel('');
        if (map) {
            map.querySelectorAll('area[href]').forEach(area => {
                if (mobile.matches) area.setAttribute('tabindex', '-1');
                else area.removeAttribute('tabindex');
            });
        }
        fitVillage();
    }

    controls.addEventListener('click', event => {
        const button = event.target.closest('[data-game-panel]');
        if (button) {
            const side = button.dataset.gamePanel;
            showPanel(body.dataset.mobilePanel === side ? '' : side);
        }
    });
    backdrop.addEventListener('click', () => showPanel(''));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && body.dataset.mobilePanel) showPanel('');
    });
    mobile.addEventListener('change', updateLayout);
    window.addEventListener('resize', fitVillage);

    document.addEventListener('touchstart', event => {
        start = null;
        if (!mobile.matches || event.touches.length !== 1) return;
        const panel = panels[body.dataset.mobilePanel];
        const onVillage = villageWidth && content.contains(event.target);
        if (!onVillage && !panel?.contains(event.target) && event.target !== backdrop) return;
        if (event.target !== backdrop && event.target.closest('input, select, textarea, button, .dialogWrapper')) return;
        const {clientX, clientY, identifier} = event.touches[0];
        const target = event.target.closest('.mobile-village-targets a, #village_map [onclick], #village_map a');
        start = {clientX, clientY, identifier, target, dismiss: event.target === backdrop};
    }, {passive: true});
    document.addEventListener('touchmove', event => {
        if (event.touches.length > 1) start = null;
    }, {passive: true});
    document.addEventListener('touchcancel', () => { start = null; });
    document.addEventListener('touchend', event => {
        if (!start) return;
        const touch = Array.from(event.changedTouches).find(item => item.identifier === start.identifier);
        const dx = touch ? touch.clientX - start.clientX : 0;
        const dy = touch ? touch.clientY - start.clientY : 0;
        const target = start.target;
        const dismiss = start.dismiss;
        start = null;
        if (touch && (target || dismiss) && Math.hypot(dx, dy) < 10 && event.cancelable) {
            event.preventDefault();
            if (dismiss) showPanel('');
            else target.dispatchEvent(new MouseEvent('click', {bubbles: true, cancelable: true}));
            return;
        }
        if (Math.abs(dx) < 55 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
        if (event.cancelable) event.preventDefault();
        const side = dx > 0 ? 'left' : 'right';
        showPanel(body.dataset.mobilePanel && body.dataset.mobilePanel !== side ? '' : side);
    }, {passive: false});

    updateLayout();
})();
