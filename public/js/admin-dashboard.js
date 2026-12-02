const sidebar = document.querySelector('#admin-sidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarScrim = document.querySelector('[data-sidebar-scrim]');

function setSidebarOpen(isOpen) {
    if (!sidebar || !sidebarToggle || !sidebarScrim) {
        return;
    }

    sidebar.classList.toggle('is-open', isOpen);
    sidebarScrim.classList.toggle('is-visible', isOpen);
    sidebarToggle.setAttribute('aria-expanded', String(isOpen));
    document.body.classList.toggle('sidebar-open', isOpen);
}

sidebarToggle?.addEventListener('click', () => {
    setSidebarOpen(!sidebar?.classList.contains('is-open'));
});

sidebarScrim?.addEventListener('click', () => setSidebarOpen(false));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSidebarOpen(false);
    }
});

const tableSearch = document.querySelector('[data-table-search]');
const tableRows = document.querySelectorAll('.data-table tbody tr');

tableSearch?.addEventListener('input', () => {
    const searchText = tableSearch.value.toLowerCase();

    tableRows.forEach((row) => {
        row.hidden = !row.textContent.toLowerCase().includes(searchText);
    });
});
