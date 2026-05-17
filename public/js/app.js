/**
 * Library Management System — Frontend JS
 * BCS-651 | AKTU
 */

'use strict';

// ── Confirm delete prompts ─────────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function (e) {
        if (!confirm(this.dataset.confirm || 'Are you sure?')) {
            e.preventDefault();
        }
    });
});

// ── Auto-dismiss alerts after 4 seconds ───────────────────────
document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
    setTimeout(() => {
        const alert = bootstrap.Alert.getOrCreateInstance(el);
        if (alert) alert.close();
    }, 4000);
});

// ── Search debounce for live search inputs ─────────────────────
function debounce(fn, delay = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

// ── ISBN auto-format (strip dashes for submission) ────────────
const isbnInput = document.getElementById('isbn');
if (isbnInput) {
    isbnInput.addEventListener('blur', function () {
        this.value = this.value.replace(/[-\s]/g, '');
    });
}

// ── Fine calculator preview (return book form) ────────────────
const dueDateInput    = document.getElementById('due_date_preview');
const finePreviewEl   = document.getElementById('fine_preview');
const fineRateEl      = document.getElementById('fine_rate');

if (dueDateInput && finePreviewEl) {
    function calculateFinePreview() {
        const due   = new Date(dueDateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const diffDays = Math.floor((today - due) / 86400000);
        const rate  = parseFloat(fineRateEl?.value || '1');

        if (diffDays > 0) {
            const fine = (diffDays * rate).toFixed(2);
            finePreviewEl.textContent = `Overdue by ${diffDays} day(s) — Estimated fine: ₹${fine}`;
            finePreviewEl.className = 'text-danger fw-semibold';
        } else {
            finePreviewEl.textContent = 'No fine — book is within due date.';
            finePreviewEl.className = 'text-success';
        }
    }

    dueDateInput.addEventListener('change', calculateFinePreview);
    calculateFinePreview();
}

// ── Table row click → navigate to detail ─────────────────────
document.querySelectorAll('tr[data-href]').forEach(row => {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function () {
        window.location.href = this.dataset.href;
    });
});

// ── Tooltip init ──────────────────────────────────────────────
const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
tooltipEls.forEach(el => new bootstrap.Tooltip(el));
