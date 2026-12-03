
(() => {
    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('mainNav');

    // Mobile navigation menu
    if (toggle && nav) {

        const closeMenu = () => {
            nav.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open navigation');
        };

        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');

            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute(
                'aria-label',
                open ? 'Close navigation' : 'Open navigation'
            );
        });

        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 680) {
                closeMenu();
            }
        });
    }

    // IPO filters
    const tabs = document.querySelectorAll('#ipoTabs .tab');
    const search = document.getElementById('ipoSearch');
    const rows = [
        ...document.querySelectorAll('#ipoTable tbody tr')
    ];
    const empty = document.getElementById('emptyState');

    let filter = 'All';

    function applyFilters() {
        const q = (search?.value || '').trim().toLowerCase();
        let visible = 0;

        rows.forEach(row => {
            const statusMatch =
                filter === 'All' || row.dataset.status === filter;

            const searchMatch =
                !q || row.dataset.name.includes(q);

            row.hidden = !(statusMatch && searchMatch);

            if (!row.hidden) {
                visible++;
            }
        });

        if (empty) {
            empty.hidden = visible !== 0;
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));

            tab.classList.add('active');
            filter = tab.dataset.filter;

            applyFilters();
        });
    });

    search?.addEventListener('input', applyFilters);

    // IPO allotment button
    document.getElementById('allotmentGo')?.addEventListener('click', () => {
        const url =
            document.getElementById('allotmentSelect')?.value;

        if (!url) {
            alert('Please select an IPO first.');
            return;
        }

        window.open(url, '_blank', 'noopener,noreferrer');
    });

})();