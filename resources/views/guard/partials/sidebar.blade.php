<button type="button" class="sidebar-open-btn" id="guardSidebarOpen" aria-label="Buka Menu">☰</button>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-row">
            <div class="logo">INNO<span>RA</span></div>
            <button type="button" class="sidebar-toggle-btn" id="guardSidebarClose" aria-label="Tutup Menu">☰</button>
        </div>
        <div class="tagline">PORTAL PENJAGA KOS</div>
    </div>

    <nav class="menu">
        <div class="menu-title">MAIN MENU</div>

        <a href="{{ route('guard.dashboard') }}" class="{{ request()->routeIs('guard.dashboard') ? 'active' : '' }}">
            <span>▦</span> Dashboard
        </a>
        <a href="{{ route('guard.sos.index') }}" class="{{ request()->routeIs('guard.sos.*') ? 'active' : '' }}">
            <span>🚨</span> Sinyal SOS
        </a>
        <a href="{{ route('guard.reports.index') }}" class="{{ request()->routeIs('guard.reports.*') ? 'active' : '' }}">
            <span>🔧</span> Laporan Kerusakan
        </a>
        <a href="{{ route('guard.properties.index') }}" class="{{ request()->routeIs('guard.properties.*') ? 'active' : '' }}">
            <span>⌂</span> Properti Dijaga
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form class="logout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">↪ &nbsp; Logout</button>
        </form>
    </div>
</aside>

<script>
    (function () {
        const key = 'innora-guard-sidebar-collapsed';
        const openBtn = document.getElementById('guardSidebarOpen');
        const closeBtn = document.getElementById('guardSidebarClose');

        if (localStorage.getItem(key) === '1') {
            document.body.classList.add('sidebar-collapsed');
        }

        function toggleSidebar() {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem(key, collapsed ? '1' : '0');
        }

        if (openBtn) openBtn.addEventListener('click', toggleSidebar);
        if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
    })();
</script>

