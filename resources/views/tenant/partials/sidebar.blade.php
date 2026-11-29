<button type="button" class="sidebar-open-btn" id="tenantSidebarOpen" aria-label="Buka Menu">☰</button>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-row">
            <div class="logo">INNO<span>RA</span></div>
            <button type="button" class="sidebar-toggle-btn" id="tenantSidebarClose" aria-label="Tutup Menu">☰</button>
        </div>
        <div class="tagline">MANAGE SMARTER. LIVE BETTER.</div>
    </div>

    <nav class="menu">

        <div class="menu-title">MAIN MENU</div>

        <a href="{{ route('tenant.dashboard') }}" class="{{ request()->routeIs('tenant.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="{{ route('tenant.my-room') }}" class="{{ request()->routeIs('tenant.my-room') ? 'active' : '' }}">
            <span class="menu-icon">▣</span>
            My Room
        </a>

        <a href="{{ route('tenant.invoices.index') }}" class="{{ request()->routeIs('tenant.invoices.*') ? 'active' : '' }}">
            <span class="menu-icon">💳</span>
            Rent & Payment
        </a>

        <a href="{{ route('tenant.reports.create') }}" class="{{ request()->routeIs('tenant.reports.*') ? 'active' : '' }}">
            <span class="menu-icon">🔧</span>
            Maintenance Reports
        </a>

        <a href="#" class="disabled" aria-disabled="true">
            <span class="menu-icon">⚡</span>
            Utilities & Meter
            <span class="coming">SOON</span>
        </a>


        <div class="menu-title">SERVICES</div>

        <a href="{{ route('tenant.security.index') }}" class="{{ request()->routeIs('tenant.security.*') ? 'active' : '' }}">
            <span class="menu-icon">🛡</span>
            Security, SOS & Contact
        </a>

        <a href="{{ route('tenant.house-rules.index') }}" class="{{ request()->routeIs('tenant.house-rules.*') ? 'active' : '' }}">
            <span class="menu-icon">▧</span>
            House Rules & Facilities
        </a>

        <a href="{{ route('tenant.help-center.index') }}" class="{{ request()->routeIs('tenant.help-center.*') ? 'active' : '' }}">
            <span class="menu-icon">?</span>
            Help Center
        </a>

        <a href="#" class="disabled" aria-disabled="true">
            <span class="menu-icon">▣</span>
            Packages & Visitors
            <span class="coming">SOON</span>
        </a>


        <div class="menu-title">ACCOUNT</div>

        <a href="{{ route('tenant.profile.index') }}" class="{{ request()->routeIs('tenant.profile.*') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>
            My Profile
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
        const key = 'innora-tenant-sidebar-collapsed';
        const openBtn = document.getElementById('tenantSidebarOpen');
        const closeBtn = document.getElementById('tenantSidebarClose');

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

