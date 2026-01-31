document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    // Load State (Desktop only usually, but good to have)
    // For mobile, we default to closed. For desktop, default open.
    const isMobile = window.innerWidth <= 768;
    
    // Toggle Function
    function toggleSidebar() {
        if (isMobile) {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('visible');
        } else {
            // Desktop collapse logic if we wanted it
            // sidebar.classList.toggle('collapsed');
            // document.querySelector('.main-content').classList.toggle('expanded');
        }
    }

    // Event Listeners
    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
    });

    // Handle Resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('open'); // Reset mobile classes
            overlay.classList.remove('visible');
        }
    });
});
