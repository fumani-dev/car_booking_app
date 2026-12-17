const returnTabs = document.querySelectorAll('[data-returns-tab]');

function selectReturnTab(selectedTab) {
    for (const tab of returnTabs) {
        const selected = tab === selectedTab;
        tab.setAttribute('aria-selected', String(selected));
        tab.tabIndex = selected ? 0 : -1;
        document.getElementById(tab.dataset.returnsTab).hidden = !selected;
    }
}

for (const tab of returnTabs) {
    tab.addEventListener('click', () => selectReturnTab(tab));
    tab.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            const currentIndex = [...returnTabs].indexOf(tab);
            const direction = event.key === 'ArrowRight' ? 1 : -1;
            const nextTab = returnTabs[(currentIndex + direction + returnTabs.length) % returnTabs.length];
            selectReturnTab(nextTab);
            nextTab.focus();
        }
    });
}
