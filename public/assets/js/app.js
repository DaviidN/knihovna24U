'use strict';

document.addEventListener('DOMContentLoaded', () => {
    initPrint();
    initClickableRows();
    initSearch();
    initSort();
    initFormValidation();
    initCharCounters();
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

function initFormValidation() {
    document.querySelectorAll('form[data-validate]').forEach((form) => {
        const fields = [...form.querySelectorAll('input[name], select[name], textarea[name]')]
            .filter((field) => field.type !== 'hidden');

        form.addEventListener('submit', (event) => {
            const invalid = fields.filter((field) => !validateField(field));

            if (invalid.length > 0) {
                event.preventDefault();
                invalid[0].focus();
            }
        });

        fields.forEach((field) => {
            field.addEventListener('input', () => {
                if (field.getAttribute('aria-invalid') === 'true') {
                    validateField(field);
                }
            });
        });
    });
}

function validateField(field) {
    const message = errorMessage(field);
    const output = field.form.querySelector(`[data-error-for="${field.name}"]`);

    if (output) output.textContent = message;

    if (message) {
        field.setAttribute('aria-invalid', 'true');
    } else {
        field.removeAttribute('aria-invalid');
    }

    return message === '';
}

function errorMessage(field) {
    const label = field.dataset.label || 'Pole';
    const { validity } = field;

    if (field.required && field.value.trim() === '') return `${label} je povinný údaj.`;
    if (validity.valid) return '';
    if (validity.valueMissing) return `${label} je povinný údaj.`;
    if (validity.tooLong) return `${label} může mít nejvýše ${field.maxLength} znaků.`;
    if (validity.badInput || validity.stepMismatch || validity.rangeUnderflow || validity.rangeOverflow) {
        return `${label} musí být celé číslo od ${field.min} do ${field.max}.`;
    }

    return `${label} má neplatnou hodnotu.`;
}

function initCharCounters() {
    document.querySelectorAll('[data-char-counter]').forEach((field) => {
        const output = field.closest('.form__field')?.querySelector('[data-char-count]');
        if (!output) return;

        const update = () => {
            output.textContent = field.value.length;
        };

        field.addEventListener('input', update);
        update();
    });
}