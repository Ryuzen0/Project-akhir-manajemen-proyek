(() => {
    function openDeleteModal(id, nama) {
        const deleteName = document.getElementById('hapusNama');
        const deleteForm = document.getElementById('hapusForm');

        if (deleteName) {
            deleteName.textContent = `"${nama}"`;
        }

        if (deleteForm) {
            deleteForm.action = `/admin/kegiatan/${id}`;
        }

        if (typeof window.openModal === 'function') {
            window.openModal('modalHapus');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const config = document.getElementById('adminKegiatanIndexConfig');

        document.querySelectorAll('.js-auto-submit').forEach((field) => {
            field.addEventListener('change', () => field.form?.submit());
        });

        document.querySelectorAll('[data-open-modal]').forEach((button) => {
            button.addEventListener('click', () => {
                if (typeof window.openModal === 'function') {
                    window.openModal(button.dataset.openModal);
                }
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', () => {
                if (typeof window.closeModal === 'function') {
                    window.closeModal(button.dataset.closeModal);
                }
            });
        });

        document.querySelectorAll('[data-delete-id]').forEach((button) => {
            button.addEventListener('click', () => openDeleteModal(button.dataset.deleteId, button.dataset.deleteName || ''));
        });

        if (config?.dataset.openAddModal === '1' && typeof window.openModal === 'function') {
            window.openModal('modalTambah');
        }

        window.setTimeout(() => document.getElementById('mainAlert')?.remove(), 4500);
    });
})();
