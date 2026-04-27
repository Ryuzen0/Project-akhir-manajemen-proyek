        const shell = document.querySelector('[data-admin-shell]');
        const overlay = document.querySelector('[data-sidebar-overlay]');
        const mobileSidebarQuery = window.matchMedia('(max-width: 1024px)');

        function setSidebarOpen(shouldOpen) {
            if (!shell) {
                return;
            }

            const canUseDrawer = mobileSidebarQuery.matches;
            const open = canUseDrawer && shouldOpen;

            shell.classList.toggle('sidebar-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        }

        function openModal(id) {
            const modal = document.getElementById(id);

            if (!modal) {
                return;
            }

            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const modal = document.getElementById(id);

            if (!modal) {
                return;
            }

            modal.classList.remove('open');
            document.body.style.overflow = '';
        }

        document.querySelector('[data-sidebar-open]')?.addEventListener('click', () => {
            setSidebarOpen(true);
        });

        document.querySelectorAll('[data-sidebar-close]').forEach(button => {
            button.addEventListener('click', () => setSidebarOpen(false));
        });

        overlay?.addEventListener('click', () => setSidebarOpen(false));

        if (typeof mobileSidebarQuery.addEventListener === 'function') {
            mobileSidebarQuery.addEventListener('change', () => setSidebarOpen(false));
        } else if (typeof mobileSidebarQuery.addListener === 'function') {
            mobileSidebarQuery.addListener(() => setSidebarOpen(false));
        }

        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.addEventListener('click', event => {
                if (event.target === backdrop) {
                    backdrop.classList.remove('open');
                    document.body.style.overflow = '';
                }
            });
        });

        window.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                setSidebarOpen(false);

                document.querySelectorAll('.modal-backdrop.open').forEach(backdrop => {
                    backdrop.classList.remove('open');
                });

                document.body.style.overflow = '';
            }
        });
    
