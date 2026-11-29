<button type="button" class="sidebar-open-btn" id="ownerSidebarOpen" aria-label="Buka Menu">☰</button>

<aside class="sidebar">

    <div class="owner-brand-row">
        <div class="logo">INNORA.</div>
        <button type="button" class="sidebar-toggle-btn" id="ownerSidebarClose" aria-label="Tutup Menu">☰</button>
    </div>

    <div class="menu-title">MAIN MENU</div>

    <nav class="menu">
        <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">▦ &nbsp; Overview</a>
        <a href="{{ route('owner.properties.index') }}" class="{{ request()->routeIs('owner.properties.*') ? 'active' : '' }}">⌂ &nbsp; Properties</a>
        <a href="{{ route('owner.rooms.index') }}" class="{{ request()->routeIs('owner.rooms.*') ? 'active' : '' }}">▤ &nbsp; Rooms</a>
        <a href="{{ route('owner.tenants.index') }}" class="{{ request()->routeIs('owner.tenants.*') ? 'active' : '' }}">♙ &nbsp; Penyewa</a>
        <a href="{{ route('owner.registrations.index') }}" class="{{ request()->routeIs('owner.registrations.*') ? 'active' : '' }}">✚ &nbsp; Registration Requests</a>
        <a href="{{ route('owner.guards.index') }}" class="{{ request()->routeIs('owner.guards.*') ? 'active' : '' }}">♧ &nbsp; Penjaga Kos</a>
        <a href="{{ route('owner.reports.index') }}" class="{{ request()->routeIs('owner.reports.*') ? 'active' : '' }}">⚒ &nbsp; Maintenance Reports</a>
        <a href="{{ route('owner.invoices.index') }}" class="{{ request()->routeIs('owner.invoices.*') ? 'active' : '' }}">💳 &nbsp; Rent & Payment</a>
        <a href="{{ route('owner.sos.index') }}" class="{{ request()->routeIs('owner.sos.*') ? 'active' : '' }}">🛡 &nbsp; Smart Security / SOS</a>
        <a href="{{ route('owner.inventory.index') }}" class="{{ request()->routeIs('owner.inventory.*') ? 'active' : '' }}">📦 &nbsp; Inventory</a>
        <a href="{{ route('owner.analytics.index') }}" class="{{ request()->routeIs('owner.analytics.*') ? 'active' : '' }}">📊 &nbsp; Reports & Analytics</a>
    </nav>

    <div class="menu-title">ACCOUNT</div>

    <nav class="menu">
        <a href="{{ route('owner.settings') }}" class="{{ request()->routeIs('owner.settings*') ? 'active' : '' }}">⚙ &nbsp; Settings</a>

        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            ↪ &nbsp; Logout
        </a>
    </nav>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

</aside>

<script>
    (function () {
        const key = 'innora-owner-sidebar-collapsed';
        const openBtn = document.getElementById('ownerSidebarOpen');
        const closeBtn = document.getElementById('ownerSidebarClose');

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

