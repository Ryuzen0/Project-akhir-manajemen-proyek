(() => {
    const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const DAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const DAY_NAMES = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    function parseEvents() {
        const raw = document.body?.getAttribute('data-calendar-events') || '{}';

        try {
            const parsed = JSON.parse(raw);
            return parsed && typeof parsed === 'object' ? parsed : {};
        } catch (error) {
            return {};
        }
    }

    function dotColor(type) {
        return {
            sholat: 'dot-sholat',
            pengajian: 'dot-pengajian',
            sosial: 'dot-sosial',
            khusus: 'dot-khusus',
        }[type] || 'dot-sholat';
    }

    function getKey(year, month, day) {
        return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    function initializeAos() {
        if (window.AOS) {
            window.AOS.init({
                duration: 800,
                once: true,
            });
            return;
        }

        if (!window.IntersectionObserver) {
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                }
            });
        }, {
            threshold: 0.1,
        });

        document.querySelectorAll('[data-aos]').forEach((element) => observer.observe(element));
    }

    function initializeCalendar() {
        const monthLabel = document.getElementById('monthLabel');
        const grid = document.getElementById('calGrid');
        const detailPanel = document.getElementById('detailPanel');
        const detailBody = document.getElementById('detailBody');
        const detailDate = document.getElementById('detailDate');
        const prevButton = document.getElementById('prevBtn');
        const nextButton = document.getElementById('nextBtn');

        if (!monthLabel || !grid || !detailPanel || !detailBody || !detailDate || !prevButton || !nextButton) {
            return;
        }

        const events = parseEvents();
        const current = new Date();
        current.setDate(1);
        let selectedKey = null;

        function render() {
            const year = current.getFullYear();
            const month = current.getMonth();

            monthLabel.textContent = `${MONTHS[month]} ${year}`;
            grid.innerHTML = '';

            DAYS.forEach((day) => {
                const label = document.createElement('div');
                label.className = 'cal-day-label';
                label.textContent = day;
                grid.appendChild(label);
            });

            const firstDay = new Date(year, month, 1).getDay();

            for (let index = 0; index < firstDay; index += 1) {
                const emptyCell = document.createElement('div');
                emptyCell.className = 'cal-day empty';
                grid.appendChild(emptyCell);
            }

            const totalDays = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            for (let day = 1; day <= totalDays; day += 1) {
                const key = getKey(year, month, day);
                const cell = document.createElement('div');
                cell.className = 'cal-day';

                if (today.getFullYear() === year && today.getMonth() === month && today.getDate() === day) {
                    cell.classList.add('today');
                }

                if (events[key]) {
                    cell.classList.add('has-event');
                }

                if (selectedKey === key) {
                    cell.classList.add('selected');
                }

                cell.innerHTML = `<div class="cal-day-num">${day}</div>`;

                if (events[key]) {
                    const dots = document.createElement('div');
                    dots.className = 'cal-dots';

                    events[key].slice(0, 3).forEach((event) => {
                        const dot = document.createElement('div');
                        dot.className = `cal-dot ${dotColor(event.type)}`;
                        dots.appendChild(dot);
                    });

                    cell.appendChild(dots);
                }

                cell.addEventListener('click', () => selectDay(key, year, month, day));
                grid.appendChild(cell);
            }
        }

        function selectDay(key, year, month, day) {
            selectedKey = key;
            render();

            detailDate.textContent = `${DAY_NAMES[new Date(year, month, day).getDay()]}, ${day} ${MONTHS[month]} ${year}`;
            detailPanel.style.display = 'block';

            const dayEvents = events[key];

            if (!dayEvents || !dayEvents.length) {
                detailBody.innerHTML = '<p class="no-event">Tidak ada kegiatan terjadwal pada hari ini.</p>';
                return;
            }

            detailBody.innerHTML = dayEvents.map((event) => `
                <div class="event-item">
                    <div class="event-badge ${dotColor(event.type)}"></div>
                    <div>
                        <div class="event-name">${event.name}</div>
                        <div class="event-meta-row">
                            <div class="event-time">${event.time || 'Waktu menyusul'}</div>
                            <span class="event-status">${event.status || 'Terjadwal'}</span>
                        </div>
                        <div class="event-desc">${event.desc || 'Detail kegiatan dapat dilihat pada halaman kegiatan.'}</div>
                    </div>
                </div>
            `).join('');
        }

        prevButton.addEventListener('click', () => {
            current.setMonth(current.getMonth() - 1);
            selectedKey = null;
            render();
            detailPanel.style.display = 'none';
        });

        nextButton.addEventListener('click', () => {
            current.setMonth(current.getMonth() + 1);
            selectedKey = null;
            render();
            detailPanel.style.display = 'none';
        });

        render();
    }

    document.addEventListener('DOMContentLoaded', () => {
        initializeAos();
        initializeCalendar();
    });
})();
