(() => {
    const queue = document.querySelector('[data-building-server-time]');
    const order = queue?.querySelector('[data-building-completion]');
    if (!order) return;

    const page = new URL(window.location.href);
    for (const action of ['a', 'b', 'c', 'd', 'id', 'ok']) {
        page.searchParams.delete(action);
    }

    const { buildingOrder, buildingCompletion } = order.dataset;
    const remaining = (Number(buildingCompletion) - Number(queue.dataset.buildingServerTime)) * 1000;
    const deadline = performance.now() + Math.max(remaining, 0);
    const retryDelay = 3000;
    let attempts = 0;
    let timer;
    let checking = false;

    async function refreshWhenComplete() {
        window.clearTimeout(timer);
        if (document.hidden || checking) return;
        const wait = deadline - performance.now();
        if (wait > 0) {
            timer = window.setTimeout(refreshWhenComplete, Math.min(wait + 500, 2147483647));
            return;
        }

        checking = true;
        try {
            const response = await fetch(page, { cache: 'no-store' });
            if (response.ok && !response.redirected) {
                const updated = new DOMParser().parseFromString(await response.text(), 'text/html');
                const sameOrder = updated.querySelector(
                    `[data-building-order="${buildingOrder}"][data-building-completion="${buildingCompletion}"]`
                );
                if (!sameOrder) {
                    window.location.replace(page);
                    return;
                }
            }
        } catch {
            // The page may be temporarily unavailable while the worker processes the queue.
        } finally {
            checking = false;
        }
        if (++attempts < 10) timer = window.setTimeout(refreshWhenComplete, retryDelay);
    }

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            attempts = 0;
            refreshWhenComplete();
        }
    });
    if (!document.hidden) refreshWhenComplete();
})();
