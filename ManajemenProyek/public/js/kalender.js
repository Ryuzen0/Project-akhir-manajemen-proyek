
   const events = window.events || {};
   

    const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const DAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    let current = new Date();
    current.setDate(1);
    let selectedKey = null;

    function getKey(y, m, d) {
        return `${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    }

    function dotColor(t) {
        return {
            sholat: 'dot-sholat',
            pengajian: 'dot-pengajian',
            sosial: 'dot-sosial',
            khusus: 'dot-khusus'
        } [t] || 'dot-sholat';
    }

    function render() {
        const y = current.getFullYear(),
            m = current.getMonth();
        document.getElementById('monthLabel').textContent = MONTHS[m] + ' ' + y;
        const grid = document.getElementById('calGrid');
        grid.innerHTML = '';
        DAYS.forEach(d => {
            const el = document.createElement('div');
            el.className = 'cal-day-label';
            el.textContent = d;
            grid.appendChild(el);
        });
        const first = new Date(y, m, 1).getDay();
        for (let i = 0; i < first; i++) {
            const el = document.createElement('div');
            el.className = 'cal-day empty';
            grid.appendChild(el);
        }
        const days = new Date(y, m + 1, 0).getDate();
        const today = new Date();
        for (let d = 1; d <= days; d++) {
            const key = getKey(y, m, d);
            const el = document.createElement('div');
            el.className = 'cal-day';
            if (today.getFullYear() === y && today.getMonth() === m && today.getDate() === d) el.classList.add('today');
            if (events[key]) el.classList.add('has-event');
            if (selectedKey === key) el.classList.add('selected');
            el.innerHTML = `<div class="cal-day-num">${d}</div>`;
            if (events[key]) {
                const dots = document.createElement('div');
                dots.className = 'cal-dots';
                events[key].slice(0, 3).forEach(ev => {
                    const dot = document.createElement('div');
                    dot.className = 'cal-dot ' + dotColor(ev.type);
                    dots.appendChild(dot);
                });
                el.appendChild(dots);
            }
            el.addEventListener('click', () => selectDay(key, y, m, d));
            grid.appendChild(el);
        }
    }

    function selectDay(key, y, m, d) {
        selectedKey = key;
        render();
        const panel = document.getElementById('detailPanel');
        const body = document.getElementById('detailBody');
        const dn = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        document.getElementById('detailDate').textContent = dn[new Date(y, m, d).getDay()] + ', ' + d + ' ' + MONTHS[
            m] + ' ' + y;
        panel.style.display = 'block';
        const evs = events[key];
        if (!evs || !evs.length) {
            body.innerHTML = '<p class="no-event">Tidak ada kegiatan terjadwal pada hari ini.</p>';
            return;
        }
        body.innerHTML = evs.map(ev =>
            `<div class="event-item"><div class="event-badge ${dotColor(ev.type)}"></div><div><div class="event-name">${ev.name}</div><div class="event-time">${ev.time}</div><div class="event-desc">${ev.desc}</div></div></div>`
            ).join('');
    }

    document.getElementById('prevBtn').addEventListener('click', () => {
        current.setMonth(current.getMonth() - 1);
        selectedKey = null;
        render();
        document.getElementById('detailPanel').style.display = 'none';
    });
    document.getElementById('nextBtn').addEventListener('click', () => {
        current.setMonth(current.getMonth() + 1);
        selectedKey = null;
        render();
        document.getElementById('detailPanel').style.display = 'none';
    });

    render();
