'use strict';

document.addEventListener('DOMContentLoaded', () => {
    initPrint();
    initClickableRows();
    initSearch();
    initSort();
});

function initPrint() {
    document.querySelectorAll('[data-print]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
}

function initClickableRows() {
    document.querySelectorAll('tr[data-href]').forEach((row) => {
        row.addEventListener('click', (event) => {
            if (event.target.closest('a')) return;
            window.location.href = row.dataset.href;
        });
    });
}

function initSort() {
    const table = document.querySelector('[data-book-table]');
    if (!table) return;

    const tbody = table.tBodies[0];
    const buttons = table.querySelectorAll('[data-sort]');
    const collator = new Intl.Collator('cs', { sensitivity: 'base', numeric: true });

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const column = btn.closest('th').cellIndex;
            const isNumber = btn.dataset.type === 'number';
            const direction = btn.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
            const factor = direction === 'ascending' ? 1 : -1;

            const rows = [...tbody.rows].sort((a, b) => {
                const x = a.cells[column].dataset.value;
                const y = b.cells[column].dataset.value;
                return factor * (isNumber ? Number(x) - Number(y) : collator.compare(x, y));
            });

            buttons.forEach((b) => b.removeAttribute('aria-sort'));
            btn.setAttribute('aria-sort', direction);
            tbody.append(...rows);
        });
    });
}

function pluralBooks(count) {
    if (count === 1) return '1 kniha';
    if (count >= 2 && count <= 4) return `${count} knihy`;
    return `${count} knih`;
}