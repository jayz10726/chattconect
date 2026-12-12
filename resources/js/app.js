import './bootstrap';

const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarPanel = document.getElementById('sidebar-panel');
const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
const mobileSidebarToggle = document.querySelector('[data-mobile-sidebar-toggle]');
const withdrawalsToggle = document.querySelector('[data-withdrawals-toggle]');
const withdrawalsDropdown = document.getElementById('withdrawals-dropdown');
const appShell = document.getElementById('app-shell');

if (sidebarToggle instanceof HTMLButtonElement) {
    const navigation = document.getElementById(sidebarToggle.getAttribute('aria-controls') ?? '');
    const desktop = window.matchMedia('(min-width: 1024px)');

    if (navigation) {
        const syncSidebar = () => {
            sidebarToggle.setAttribute('aria-expanded', String(desktop.matches));
            if (desktop.matches) {
                sidebarPanel?.classList.remove('-translate-x-full');
                sidebarPanel?.classList.remove('hidden');
                appShell?.classList.add('lg:grid-cols-[250px_minmax(0,1fr)]');
                appShell?.classList.remove('lg:grid-cols-1');
                sidebarOverlay?.classList.add('hidden');
            } else {
                sidebarPanel?.classList.add('-translate-x-full');
                sidebarOverlay?.classList.add('hidden');
            }
        };

        sidebarToggle.addEventListener('click', () => {
            const isExpanded = sidebarToggle.getAttribute('aria-expanded') === 'true';
            if (isExpanded) {
                if (desktop.matches) {
                    sidebarPanel?.classList.add('hidden');
                    appShell?.classList.remove('lg:grid-cols-[250px_minmax(0,1fr)]');
                    appShell?.classList.add('lg:grid-cols-1');
                    sidebarToggle.setAttribute('aria-expanded', 'false');
                } else {
                    sidebarPanel?.classList.add('-translate-x-full');
                    sidebarOverlay?.classList.add('hidden');
                    sidebarToggle.setAttribute('aria-expanded', 'false');
                }
            } else {
                if (desktop.matches) {
                    sidebarPanel?.classList.remove('hidden');
                    appShell?.classList.remove('lg:grid-cols-1');
                    appShell?.classList.add('lg:grid-cols-[250px_minmax(0,1fr)]');
                    sidebarToggle.setAttribute('aria-expanded', 'true');
                } else {
                    sidebarPanel?.classList.remove('-translate-x-full');
                    sidebarOverlay?.classList.remove('hidden');
                    sidebarToggle.setAttribute('aria-expanded', 'true');
                }
            }
        });

        sidebarOverlay?.addEventListener('click', () => {
            sidebarPanel?.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            sidebarToggle.setAttribute('aria-expanded', 'false');
        });

        desktop.addEventListener('change', syncSidebar);
        syncSidebar();
    }
}

if (mobileSidebarToggle instanceof HTMLButtonElement) {
    mobileSidebarToggle.addEventListener('click', () => {
        sidebarPanel?.classList.remove('-translate-x-full');
        sidebarOverlay?.classList.remove('hidden');
        mobileSidebarToggle.setAttribute('aria-expanded', 'true');
    });
}

if (withdrawalsToggle instanceof HTMLButtonElement && withdrawalsDropdown) {
    withdrawalsToggle.addEventListener('click', () => {
        const isExpanded = withdrawalsToggle.getAttribute('aria-expanded') === 'true';
        withdrawalsToggle.setAttribute('aria-expanded', String(!isExpanded));
        withdrawalsDropdown.classList.toggle('grid-rows-[0fr]', isExpanded);
        withdrawalsDropdown.classList.toggle('grid-rows-[1fr]', !isExpanded);
        withdrawalsToggle.querySelector('svg')?.classList.toggle('rotate-180', !isExpanded);
    });
}
