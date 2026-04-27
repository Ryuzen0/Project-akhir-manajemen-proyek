(() => {
    const config = document.getElementById('adminKegiatanEditConfig');

    if (!config) {
        return;
    }

    const initialFotoCount = Number(config.dataset.initialFotoCount || 0);
    const toDelete = new Set();
    let newFiles = [];

    function updateCatatanVisibility() {
        const wrap = document.getElementById('catatanWrap');
        const activeStatus = document.querySelector('input[name="status"]:checked')?.value;

        if (!wrap) {
            return;
        }

        wrap.classList.toggle('is-hidden', !['done', 'cancelled'].includes(activeStatus));
    }

    function updateFotoCount() {
        const counter = document.getElementById('fotoCount');

        if (counter) {
            counter.textContent = `${initialFotoCount - toDelete.size + newFiles.length} foto`;
        }
    }

    function markHapusFoto(id, button) {
        const item = document.getElementById(`fitem-${id}`);
        const checkbox = document.getElementById(`del-${id}`);

        if (!item || !checkbox) {
            return;
        }

        if (toDelete.has(id)) {
            toDelete.delete(id);
            checkbox.checked = false;
            item.classList.remove('deleted');
            button.title = 'Hapus foto ini';
        } else {
            toDelete.add(id);
            checkbox.checked = true;
            item.classList.add('deleted');
            button.title = 'Batal hapus';
        }

        updateFotoCount();
    }

    function syncInputFiles() {
        const input = document.getElementById('fotoInput');

        if (!input) {
            return;
        }

        if (typeof DataTransfer === 'undefined') {
            return;
        }

        const dataTransfer = new DataTransfer();
        newFiles.forEach((file) => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
    }

    function removeNew(index) {
        newFiles.splice(index, 1);
        renderNewPreviews();
    }

    function renderNewPreviews() {
        const wrap = document.getElementById('newFotosPreview');

        if (!wrap) {
            return;
        }

        wrap.innerHTML = '';

        newFiles.forEach((file, index) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'new-foto-item';

            const image = document.createElement('img');
            image.src = url;
            image.alt = 'Preview foto baru';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'rm';
            removeButton.textContent = 'x';
            removeButton.addEventListener('click', () => removeNew(index));

            const captionInput = document.createElement('input');
            captionInput.type = 'text';
            captionInput.className = 'cap-input';
            captionInput.placeholder = 'Caption...';
            captionInput.name = 'captions[]';

            item.appendChild(image);
            item.appendChild(removeButton);
            item.appendChild(captionInput);
            wrap.appendChild(item);
        });

        syncInputFiles();
        updateFotoCount();
    }

    function previewFotos(files) {
        Array.from(files).forEach((file) => {
            const totalFotos = initialFotoCount - toDelete.size + newFiles.length;

            if (totalFotos < 10) {
                newFiles.push(file);
            }
        });

        renderNewPreviews();
    }

    function bindEvents() {
        document.querySelectorAll('input[name="status"]').forEach((input) => {
            input.addEventListener('change', updateCatatanVisibility);
        });

        document.querySelectorAll('[data-delete-foto]').forEach((button) => {
            button.addEventListener('click', () => markHapusFoto(button.dataset.deleteFoto, button));
        });

        const uploadZone = document.getElementById('uploadZone');
        const fotoInput = document.getElementById('fotoInput');

        uploadZone?.addEventListener('click', () => fotoInput?.click());
        uploadZone?.addEventListener('dragover', (event) => {
            event.preventDefault();
            uploadZone.classList.add('dragover');
        });
        uploadZone?.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
        uploadZone?.addEventListener('drop', (event) => {
            event.preventDefault();
            uploadZone.classList.remove('dragover');
            previewFotos(event.dataTransfer?.files || []);
        });

        fotoInput?.addEventListener('change', (event) => {
            previewFotos(event.target.files || []);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindEvents();
        updateCatatanVisibility();
        updateFotoCount();
    });
})();
