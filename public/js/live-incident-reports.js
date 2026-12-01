(() => {
    const sections = document.querySelectorAll('[data-live-report-section]');
    if (!sections.length) return;

    const lastMarkup = new WeakMap();
    let requestInFlight = false;

    function updateSection(section, markup) {
        if (typeof markup !== 'string' || lastMarkup.get(section) === markup) return;
        if (section.contains(document.activeElement)) return;
        if (section.dataset.liveReportSection === 'results' && document.querySelector('#evidence-viewer[open]')) return;

        const selectedOption = section.matches('select') ? section.selectedOptions[0] : null;
        if (section.innerHTML.trim() !== markup.trim()) {
            section.innerHTML = markup;

            if (selectedOption) {
                if (![...section.options].some((option) => option.value === selectedOption.value)) {
                    section.add(selectedOption);
                }
                section.value = selectedOption.value;
            }
        }
        lastMarkup.set(section, markup);
    }

    async function refreshReports() {
        if (document.visibilityState !== 'visible' || requestInFlight) return;

        requestInFlight = true;
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 8000);
        try {
            const response = await fetch(window.location.href, {
                headers: { Accept: 'application/json', 'X-CrossGuard-Reports': '1' },
                cache: 'no-store',
                credentials: 'same-origin',
                redirect: 'error',
                signal: controller.signal,
            });
            if (!response.ok) return;

            const reportSections = await response.json();
            sections.forEach((section) => updateSection(section, reportSections[section.dataset.liveReportSection]));
        } catch {
            // Keep the visible reports while the connection recovers.
        } finally {
            window.clearTimeout(timeout);
            requestInFlight = false;
        }
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || !(event.target instanceof Element) || event.target.closest('a, button')) return;

        const row = event.target.closest('.clickable-incident-row');
        if (row) window.location.assign(row.dataset.detailUrl);
    });
    document.addEventListener('keydown', (event) => {
        if (!(event.target instanceof Element) || !event.target.matches('.clickable-incident-row') || !['Enter', ' '].includes(event.key)) return;

        event.preventDefault();
        window.location.assign(event.target.dataset.detailUrl);
    });

    document.addEventListener('visibilitychange', refreshReports);
    window.setInterval(refreshReports, 3000);
})();
