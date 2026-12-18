(() => {
    const events = Array.from(document.querySelectorAll('[data-event-due]'));
    if (!events.length) return;
    const order = events.reduce((first, event) =>
        Number(event.dataset.eventDelay) < Number(first.dataset.eventDelay) ? event : first
    );

    const page = new URL(window.location.href);
    const actions = page.pathname.endsWith('/build.php') ? ['a', 'c', 't', 'free'] : ['a', 'b', 'c', 'd', 'id', 'ok'];
    for (const action of actions) {
        page.searchParams.delete(action);
    }

    const { eventId, eventDue, eventDelay } = order.dataset;
    const remaining = Number(eventDelay) * 1000;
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
                    `[data-event-id="${eventId}"][data-event-due="${eventDue}"]`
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
