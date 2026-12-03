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
const inventoryRows = document.querySelectorAll('.inventory-table tbody tr');
const categoryFilter = document.querySelector('[data-inventory-category]');
const conditionFilter = document.querySelector('[data-inventory-condition]');
const visibleCount = document.querySelector('[data-inventory-visible-count]');

function filterInventory() {
    const searchText = tableSearch?.value.trim().toLowerCase() ?? '';
    const category = categoryFilter?.value ?? '';
    const condition = conditionFilter?.value ?? '';
    let visibleRows = 0;

    inventoryRows.forEach((row) => {
        const matchesSearch = row.textContent.toLowerCase().includes(searchText);
        const matchesCategory = !category || row.dataset.category === category;
        const matchesCondition = !condition || row.dataset.condition === condition;
        const isVisible = matchesSearch && matchesCategory && matchesCondition;

        row.hidden = !isVisible;
        visibleRows += Number(isVisible);
    });

    if (visibleCount) {
        visibleCount.textContent = String(visibleRows);
    }
}

if (inventoryRows.length > 0) {
    tableSearch?.addEventListener('input', filterInventory);
    categoryFilter?.addEventListener('change', filterInventory);
    conditionFilter?.addEventListener('change', filterInventory);
} else {
    tableSearch?.addEventListener('input', () => {
        const searchText = tableSearch.value.toLowerCase();

        tableRows.forEach((row) => {
            row.hidden = !row.textContent.toLowerCase().includes(searchText);
        });
    });
}
