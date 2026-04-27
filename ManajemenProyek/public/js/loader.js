(() => {
    const loader = document.getElementById('pageLoader');
    const title = document.getElementById('pageLoaderTitle');

    if (!loader) {
        return;
    }

    function setMessage(message) {
        if (title && message) {
            title.textContent = message;
        }
    }

    function showLoader(message = 'Memuat halaman...') {
        setMessage(message);
        loader.classList.remove('is-hidden');
        document.body?.classList.add('page-loading');
    }

    function hideLoader() {
        loader.classList.add('is-hidden');
        document.body?.classList.remove('page-loading');
        setMessage('Memuat halaman...');
    }

    function shouldHandleLink(link, event) {
        const href = link.getAttribute('href');

        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
            return false;
        }

        if (link.dataset.skipLoader === 'true' || link.hasAttribute('download')) {
            return false;
        }

        if (link.target && link.target !== '_self') {
            return false;
        }

        if (event.defaultPrevented || event.button !== 0) {
            return false;
        }

        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return false;
        }

        return true;
    }

    window.showPageLoader = showLoader;
    window.hidePageLoader = hideLoader;

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');

        if (!link || !shouldHandleLink(link, event)) {
            return;
        }

        showLoader(link.dataset.loaderText || 'Membuka halaman...');
    }, true);

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || form.dataset.skipLoader === 'true') {
            return;
        }

        const submitter = event.submitter;
        const message = submitter?.dataset.loaderText || form.dataset.loaderText || 'Memproses data...';
        showLoader(message);
    }, true);

    window.addEventListener('load', () => {
        window.setTimeout(hideLoader, 180);
    });

    window.addEventListener('pageshow', hideLoader);
})();
