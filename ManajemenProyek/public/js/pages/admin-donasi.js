(() => {
    function openEditModal(id) {
        if (typeof window.openModal === 'function') {
            window.openModal(`modal-prog-${id}`);
        }
    }

    function formatRp(number) {
        const value = parseInt(number, 10) || 0;

        if (value >= 1e9) {
            return `Rp ${(value / 1e9).toFixed(1).replace('.', ',')} M`;
        }

        if (value >= 1e6) {
            const juta = value / 1e6;
            return `Rp ${(juta % 1 === 0 ? juta.toFixed(0) : juta.toFixed(1)).replace('.', ',')} Jt`;
        }

        return `Rp ${value.toLocaleString('id-ID')}`;
    }

    function updateProg(id) {
        const form = document.getElementById(`form-prog-${id}`);

        if (!form) {
            return;
        }

        const target = parseInt(form.querySelector('[name="target_amount"]')?.value || 0, 10) || 0;
        const collected = parseInt(form.querySelector('[name="collected_amount"]')?.value || 0, 10) || 0;
        const percent = target > 0 ? Math.min(100, Math.round((collected / target) * 100)) : 0;
        const remaining = Math.max(0, target - collected);
        const color = percent >= 75 ? 'var(--primary)' : percent >= 40 ? '#d97706' : 'var(--danger)';

        const updates = [
            [`mpColl-${id}`, formatRp(collected)],
            [`mpTarget-${id}`, formatRp(target)],
            [`mpPct-${id}`, `${percent}%`],
            [`mpSisa-${id}`, formatRp(remaining)],
            [`plNum-${id}`, `${percent}%`],
        ];

        updates.forEach(([elementId, value]) => {
            const element = document.getElementById(elementId);

            if (element) {
                element.textContent = value;
            }
        });

        const mainBar = document.getElementById(`mpBar-${id}`);
        const liveNumber = document.getElementById(`plNum-${id}`);
        const liveBar = document.getElementById(`plFill-${id}`);

        if (mainBar) {
            mainBar.style.width = `${percent}%`;
        }

        if (liveNumber) {
            liveNumber.style.color = color;
        }

        if (liveBar) {
            liveBar.style.width = `${percent}%`;
            liveBar.style.background = color;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-auto-submit-form]').forEach((input) => {
            input.addEventListener('change', () => input.closest('form')?.submit());
        });

        document.querySelectorAll('[data-open-edit-modal]').forEach((button) => {
            button.addEventListener('click', () => openEditModal(button.dataset.openEditModal));
        });

        document.querySelectorAll('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', () => {
                if (typeof window.closeModal === 'function') {
                    window.closeModal(button.dataset.closeModal);
                }
            });
        });

        document.querySelectorAll('[data-sync-label]').forEach((input) => {
            input.addEventListener('input', () => {
                const label = document.getElementById(`mpLabel-${input.dataset.syncLabel}`);
                if (label) {
                    label.textContent = input.value;
                }
            });
        });

        document.querySelectorAll('[data-sync-donatur]').forEach((input) => {
            input.addEventListener('input', () => {
                const target = document.getElementById(`mpDon-${input.dataset.syncDonatur}`);
                if (target) {
                    target.textContent = `${Number(input.value || 0).toLocaleString('id-ID')} donatur`;
                }
            });
        });

        document.querySelectorAll('[data-update-prog]').forEach((input) => {
            input.addEventListener('input', () => updateProg(input.dataset.updateProg));
        });

        window.setTimeout(() => document.getElementById('mainAlert')?.remove(), 4500);
    });
})();
    
