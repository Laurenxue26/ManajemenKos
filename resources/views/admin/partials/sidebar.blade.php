<button type="button" class="sidebar-open-btn" id="adminSidebarOpen" aria-label="Buka Menu">☰</button>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-row">
            <div class="logo">INNO<span>RA</span></div>
            <button type="button" class="sidebar-toggle-btn" id="adminSidebarClose" aria-label="Tutup Menu">☰</button>
        </div>
        <div class="tagline">SUPER ADMIN PUSAT</div>
    </div>

    <nav class="menu">
        <div class="menu-title">PLATFORM PUSAT</div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>▦</span> Overview Platform
        </a>
        <a href="{{ route('admin.owners.index') }}" class="{{ request()->routeIs('admin.owners.*') ? 'active' : '' }}">
            <span>♙</span> Kelola Owner
        </a>
        <a href="{{ route('admin.subscriptions.index') }}" class="{{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
            <span>💳</span> Paket Langganan
        </a>
        <a href="{{ route('admin.devices.index') }}" class="{{ request()->routeIs('admin.devices.*') ? 'active' : '' }}">
            <span>📡</span> Device Owner
        </a>
        <a href="{{ route('admin.properties.index') }}" class="{{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
            <span>⌂</span> Semua Properti
        </a>
        <a href="{{ route('admin.short-links.index') }}" class="{{ request()->routeIs('admin.short-links.*') ? 'active' : '' }}">
            <span>🔗</span> Short Link
        </a>
        <a href="{{ route('admin.marketing.index') }}" class="{{ request()->routeIs('admin.marketing.*') ? 'active' : '' }}">
            <span>📈</span> Laporan Pemasaran
        </a>
        <a href="{{ route('admin.security.index') }}" class="{{ request()->routeIs('admin.security.*') ? 'active' : '' }}">
            <span>🛡</span> Sistem & Keamanan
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
        const key = 'innora-admin-sidebar-collapsed';
        const openBtn = document.getElementById('adminSidebarOpen');
        const closeBtn = document.getElementById('adminSidebarClose');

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

