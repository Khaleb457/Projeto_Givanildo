document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('openMenuBtn');
    const closeBtn = document.getElementById('closeMenuBtn');
    const sidebar = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    const openMenu = () => {
        if (!sidebar) return;
        sidebar.classList.add('active', 'visible');
        if (sidebarOverlay) sidebarOverlay.classList.add('visible');
    };

    const closeMenu = () => {
        if (!sidebar) return;
        sidebar.classList.remove('active', 'visible');
        if (sidebarOverlay) sidebarOverlay.classList.remove('visible');
    };

    if (openBtn) {
        openBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            openMenu();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeMenu);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', (e) => {
            if (e.target === sidebarOverlay) {
                closeMenu();
            }
        });
    }
});