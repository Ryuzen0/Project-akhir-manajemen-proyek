(() => {
    const config = document.getElementById('donasiPageData');

    if (!config) {
        return;
    }

    const liveUrl = config.dataset.liveUrl || '';
    let programList = [];
    let selectedProgramId = config.dataset.selectedProgramId ? Number(config.dataset.selectedProgramId) : null;
    let selectedNominal = String(config.dataset.selectedNominal || '').replace(/[^0-9]/g, '');
    let toastTimer;

    try {
        const parsedPrograms = JSON.parse(config.dataset.programs || '[]');
        programList = Array.isArray(parsedPrograms) ? parsedPrograms.slice() : [];
    } catch (error) {
        programList = [];
    }

    function showToast(message) {
        const toast = document.getElementById('toast');

        if (!toast) {
            return;
        }

        toast.textContent = message;
        toast.classList.add('show');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('show'), 2400);
    }

    function formatCurrency(number) {
        return 'Rp ' + Number(number || 0).toLocaleString('id-ID');
    }

    function hasAnyActiveProgram() {
        return programList.some((program) => isProgramActive(program));
    }

    function isProgramActive(program) {
        return program?.is_active === true || program?.is_active === 1 || program?.is_active === '1';
    }

    function getSelectedProgram() {
        const exactProgram = programList.find((program) => Number(program.id) === Number(selectedProgramId));

        if (exactProgram && (isProgramActive(exactProgram) || !hasAnyActiveProgram())) {
            return exactProgram;
        }

        return programList.find((program) => isProgramActive(program)) || exactProgram || programList[0] || null;
    }

    function syncHistory(program) {
        if (!program?.slug) {
            return;
        }

        const url = new URL(window.location.href);
        url.searchParams.set('program', program.slug);
        window.history.replaceState({}, '', url);
    }

    function renderSummary(summary) {
        if (!summary) {
            return;
        }

        const totalPrograms = document.getElementById('summaryPrograms');
        const activePrograms = document.getElementById('summaryActive');
        const totalCollected = document.getElementById('summaryCollected');

        if (totalPrograms) {
            totalPrograms.textContent = summary.program_count;
        }

        if (activePrograms) {
            activePrograms.textContent = summary.active_count;
        }

        if (totalCollected) {
            totalCollected.textContent = summary.collected_total_format;
        }
    }

    function renderCard(card, program) {
        const active = isProgramActive(program);
        const icon = card.querySelector('[data-field="icon"]');
        const status = card.querySelector('[data-field="status"]');
        const name = card.querySelector('[data-field="name"]');
        const description = card.querySelector('[data-field="description"]');
        const bar = card.querySelector('[data-field="bar"]');
        const percent = card.querySelector('[data-field="percent"]');
        const meta = card.querySelector('[data-field="meta"]');

        card.classList.toggle('selected', Number(program.id) === Number(selectedProgramId));
        card.classList.toggle('inactive', !active);
        card.disabled = !active;
        card.setAttribute('aria-disabled', String(!active));
        card.title = active ? 'Pilih program ini' : 'Program ini sedang ditutup oleh admin';

        if (icon) {
            icon.textContent = program.icon;
            icon.style.background = program.card_color;
        }

        if (status) {
            status.textContent = program.status_label;
        }

        if (name) {
            name.textContent = program.name;
        }

        if (description) {
            description.textContent = program.description;
        }

        if (bar) {
            bar.style.width = `${program.persen}%`;
            bar.style.background = program.accent_color;
        }

        if (percent) {
            percent.textContent = `Terkumpul ${program.persen}%`;
        }

        if (meta) {
            meta.textContent = `${program.collected_format} / ${program.target_format}`;
        }
    }

    function renderProgramGrid() {
        const grid = document.getElementById('programGrid');

        if (!grid) {
            return;
        }

        const cardsById = new Map(
            Array.from(grid.querySelectorAll('[data-program-card]')).map((card) => [Number(card.dataset.programId), card]),
        );

        programList.forEach((program) => {
            const card = cardsById.get(Number(program.id));

            if (!card) {
                return;
            }

            renderCard(card, program);
            grid.appendChild(card);
        });
    }

    function syncNominalChips() {
        document.querySelectorAll('[data-nominal-chip]').forEach((chip) => {
            chip.classList.toggle('active', chip.dataset.value === selectedNominal);
        });
    }

    function syncDonationForm(program) {
        if (!program) {
            return;
        }

        const hiddenProgram = document.getElementById('donationProgramId');
        const programLabel = document.getElementById('transactionProgramLabel');
        const transferLabel = document.getElementById('transactionTransferLabel');
        const transferHint = document.getElementById('selectedTransferHint');
        const lockNote = document.getElementById('programLockedNote');
        const donationForm = document.getElementById('donationForm');
        const amountInput = document.getElementById('donationAmount');
        const copyConfirmationButton = document.getElementById('copyConfirmationButton');
        const copyTransferButton = document.getElementById('copyTransferButton');
        const submitButton = document.getElementById('submitDonationButton');
        const active = isProgramActive(program);

        if (hiddenProgram) {
            hiddenProgram.value = active ? program.id : '';
        }

        if (programLabel) {
            programLabel.textContent = program.name;
        }

        if (transferLabel) {
            transferLabel.textContent = active ? `Donasi - ${program.name}` : 'Program sedang ditutup';
        }

        donationForm?.querySelectorAll('input, textarea, button').forEach((field) => {
            if (field.id === 'donationProgramId') {
                return;
            }

            field.disabled = !active;
        });

        if (copyConfirmationButton) {
            copyConfirmationButton.disabled = !active;
        }

        if (copyTransferButton) {
            copyTransferButton.disabled = !active;
        }

        if (submitButton) {
            submitButton.disabled = !active;
        }

        if (transferHint) {
            transferHint.textContent = active
                ? `Gunakan keterangan: Donasi - ${program.name}`
                : hasAnyActiveProgram()
                    ? 'Program ini sedang ditutup admin dan tidak bisa dipilih untuk donasi baru.'
                    : 'Saat ini semua program donasi sedang ditutup sementara oleh admin.';
        }

        if (lockNote) {
            lockNote.hidden = active;
            const noteContent = lockNote.querySelector('div');

            if (noteContent) {
                noteContent.textContent = hasAnyActiveProgram()
                    ? 'Program ini sedang ditutup admin. Silakan pilih program lain yang masih aktif untuk mengirim konfirmasi donasi.'
                    : 'Saat ini belum ada program donasi yang aktif. Silakan tunggu sampai admin membuka kembali program donasi.';
            }
        }

        if (amountInput && selectedNominal) {
            amountInput.value = selectedNominal;
        }
    }

    function updateConfirmationMessage() {
        const program = getSelectedProgram();
        const confirmNominal = document.getElementById('confirmNominal');
        const confirmationMessage = document.getElementById('confirmationMessage');
        const nominalText = selectedNominal ? formatCurrency(selectedNominal) : 'Belum dipilih';

        if (confirmNominal) {
            confirmNominal.textContent = nominalText;
        }

        if (!program || !confirmationMessage) {
            return;
        }

        if (!isProgramActive(program)) {
            confirmationMessage.textContent = hasAnyActiveProgram()
                ? `Program ${program.name} sedang ditutup admin. Pilih program aktif lain untuk membuat konfirmasi donasi baru.`
                : 'Saat ini belum ada program donasi yang aktif. Silakan tunggu sampai admin membuka kembali program donasi.';
            return;
        }

        confirmationMessage.textContent = selectedNominal
            ? `Assalamualaikum, saya telah berdonasi untuk program ${program.name} sebesar ${nominalText}. Mohon dicatat, terima kasih.`
            : `Assalamualaikum, saya telah berdonasi untuk program ${program.name}. Nominal transfer akan saya konfirmasi menyusul. Mohon dicatat, terima kasih.`;
    }

    function renderSelectedProgram() {
        const program = getSelectedProgram();

        if (!program) {
            return;
        }

        selectedProgramId = Number(program.id);
        syncHistory(program);

        const card = document.getElementById('selectedProgramCard');
        const status = document.getElementById('selectedStatus');
        const selectedBar = document.getElementById('selectedBar');

        if (card) {
            card.style.setProperty('--selected-accent', program.accent_color);
            card.style.setProperty('--selected-bg', program.card_color);
        }

        const contentMap = [
            ['selectedIcon', program.icon],
            ['selectedName', program.name],
            ['selectedDescription', program.description],
            ['selectedCollected', program.collected_format],
            ['selectedTarget', program.target_format],
            ['selectedPercent', `${program.persen}%`],
            ['selectedDonatur', `${Number(program.donatur_count).toLocaleString('id-ID')} donatur`],
            ['selectedSisa', `Sisa ${program.sisa_format}`],
            ['confirmProgram', program.name],
        ];

        contentMap.forEach(([id, value]) => {
            const element = document.getElementById(id);

            if (element) {
                element.textContent = value;
            }
        });

        if (selectedBar) {
            selectedBar.style.width = `${program.persen}%`;
        }

        if (status) {
            status.textContent = program.status_label;
            status.classList.toggle('is-active', isProgramActive(program));
            status.classList.toggle('is-paused', !isProgramActive(program));
        }

        syncDonationForm(program);
        updateConfirmationMessage();
        renderProgramGrid();
        syncNominalChips();
    }

    function selectProgram(programId) {
        const program = programList.find((item) => Number(item.id) === Number(programId));

        if (!program) {
            return;
        }

        if (!isProgramActive(program)) {
            showToast('Program ini sedang ditutup oleh admin dan tidak bisa dipilih.');
            return;
        }

        selectedProgramId = Number(programId);
        renderSelectedProgram();
    }

    function setSelectedNominal(value, sourceElement = null) {
        selectedNominal = String(value || '').replace(/[^0-9]/g, '');

        const nominalCustom = document.getElementById('nominalCustom');
        const donationAmount = document.getElementById('donationAmount');

        if (nominalCustom) {
            nominalCustom.value = selectedNominal ? formatCurrency(selectedNominal) : '';
        }

        if (donationAmount) {
            donationAmount.value = selectedNominal;
        }

        if (sourceElement) {
            document.querySelectorAll('[data-nominal-chip]').forEach((chip) => chip.classList.remove('active'));
            sourceElement.classList.add('active');
        } else {
            syncNominalChips();
        }

        updateConfirmationMessage();
    }

    async function copyText(text, successMessage) {
        if (!navigator.clipboard?.writeText) {
            showToast('Browser belum mendukung fitur salin otomatis.');
            return;
        }

        await navigator.clipboard.writeText(text);
        showToast(successMessage);
    }

    function handleCopyRek(button) {
        const number = button.dataset.copyRek;

        if (!number) {
            return;
        }

        copyText(number, 'Nomor rekening berhasil disalin.');

        const originalLabel = button.textContent;
        button.textContent = 'Disalin';

        window.setTimeout(() => {
            button.textContent = originalLabel;
        }, 1400);
    }

    function copyNominal() {
        if (!selectedNominal) {
            showToast('Pilih atau isi nominal terlebih dahulu.');
            return;
        }

        copyText(selectedNominal, 'Nominal transfer berhasil disalin.');
    }

    function copyTransferNote() {
        const program = getSelectedProgram();

        if (!program) {
            return;
        }

        if (!isProgramActive(program)) {
            showToast('Program ini sedang ditutup oleh admin.');
            return;
        }

        copyText(`Donasi - ${program.name}`, 'Keterangan transfer berhasil disalin.');
    }

    function copyConfirmation() {
        const program = getSelectedProgram();

        if (!program || !isProgramActive(program)) {
            showToast('Pilih program yang masih aktif terlebih dahulu.');
            return;
        }

        const message = document.getElementById('confirmationMessage')?.textContent.trim();

        if (!message) {
            return;
        }

        copyText(message, 'Format konfirmasi berhasil disalin.');
    }

    function copyTransactionCode(button) {
        const code = button?.dataset.copyTransactionCode;

        if (!code) {
            showToast('Kode transaksi belum tersedia.');
            return;
        }

        copyText(code, 'Kode transaksi berhasil disalin.');
    }

    async function refreshPrograms() {
        if (!liveUrl) {
            return;
        }

        try {
            const response = await fetch(liveUrl, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            programList = Array.isArray(data.programs) ? data.programs : [];
            renderSummary(data.summary);
            renderSelectedProgram();
        } catch (error) {
            // Abaikan error polling agar interaksi pengguna tetap nyaman.
        }
    }

    function bindEvents() {
        document.querySelectorAll('[data-program-card]').forEach((card) => {
            card.addEventListener('click', () => selectProgram(Number(card.dataset.programId)));
        });

        document.querySelectorAll('[data-copy-rek]').forEach((button) => {
            button.addEventListener('click', () => handleCopyRek(button));
        });

        document.querySelectorAll('[data-nominal-chip]').forEach((button) => {
            button.addEventListener('click', () => setSelectedNominal(button.dataset.value, button));
        });

        document.getElementById('nominalCustom')?.addEventListener('input', (event) => {
            setSelectedNominal(event.target.value);
        });

        document.getElementById('donationAmount')?.addEventListener('input', (event) => {
            setSelectedNominal(event.target.value);
        });

        document.getElementById('copyNominalButton')?.addEventListener('click', copyNominal);
        document.getElementById('copyConfirmationButton')?.addEventListener('click', copyConfirmation);
        document.getElementById('copyTransferButton')?.addEventListener('click', copyTransferNote);
        document.querySelectorAll('[data-copy-transaction-code]').forEach((button) => {
            button.addEventListener('click', () => copyTransactionCode(button));
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindEvents();

        if (selectedNominal) {
            setSelectedNominal(selectedNominal);
        }

        renderSelectedProgram();

        if (config.dataset.scrollToForm === '1') {
            window.setTimeout(() => {
                document.getElementById('donasi-form')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                });
            }, 150);
        }

        window.setTimeout(refreshPrograms, 3000);
        window.setInterval(refreshPrograms, 10000);
    });
})();
    
