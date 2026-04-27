        // Simple AOS
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) e.target.classList.add('aos-animate');
            });
        }, {
            threshold: 0.1
        });
        document.querySelectorAll('[data-aos]').forEach(el => observer.observe(el));

        const publicNav = document.querySelector('[data-mobile-nav]');
        const publicNavToggle = document.querySelector('[data-nav-toggle]');
        const publicNavMenu = document.querySelector('[data-nav-menu]');

        if (publicNav && publicNavToggle && publicNavMenu) {
            const closePublicNav = () => {
                publicNav.classList.remove('is-open');
                publicNavToggle.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('nav-open');
            };

            publicNavToggle.addEventListener('click', () => {
                const willOpen = !publicNav.classList.contains('is-open');
                publicNav.classList.toggle('is-open', willOpen);
                publicNavToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                document.body.classList.toggle('nav-open', willOpen);
            });

            publicNavMenu.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', closePublicNav);
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth > 960) {
                    closePublicNav();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closePublicNav();
                }
            });
        }
    
