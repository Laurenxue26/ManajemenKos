<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        background: #241b22;
        color: #f5edf0;
        padding: 26px 16px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        z-index: 30;
        transition: transform .25s ease;
    }

    body.sidebar-collapsed .sidebar {
        transform: translateX(-100%);
    }

    body.sidebar-collapsed .main {
        margin-left: 0 !important;
        padding-left: 80px !important;
    }

    .main {
        transition: margin-left .25s ease, padding-left .25s ease;
    }

    .sidebar-open-btn {
        display: none;
        position: fixed;
        top: 28px;
        left: 22px;
        z-index: 25;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #ffffff;
        border: 1px solid #eee5ea;
        color: #30242c;
        font-size: 18px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(36, 27, 34, 0.08);
    }

    body.sidebar-collapsed .sidebar-open-btn {
        display: inline-flex;
    }

    .brand {
        padding: 0 12px 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 4px;
    }

    .brand-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .logo {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: 3px;
        color: #f5edf0;
    }

    .logo span {
        color: #d99baf;
    }

    .tagline {
        color: #9f8995;
        font-size: 9px;
        letter-spacing: 0.8px;
        margin-top: 4px;
    }

    .sidebar-toggle-btn {
        background: rgba(255, 255, 255, 0.08);
        border: none;
        color: #f5edf0;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-toggle-btn:hover {
        background: #704456;
    }

    .menu-title {
        color: #9f8995;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin: 20px 12px 8px;
    }

    .menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        margin-bottom: 4px;
        color: #c8b8c1;
        text-decoration: none;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 500;
        transition: .2s;
    }

    .menu a:hover,
    .menu a.active {
        background: #704456;
        color: #ffffff;
    }

    .sidebar-bottom {
        margin-top: auto;
        padding-top: 25px;
    }

    .logout button {
        width: 100%;
        background: transparent;
        border: 1px solid #44343f;
        color: #c8b8c1;
        padding: 12px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        font-size: 12px;
    }

    .logout button:hover {
        background: #704456;
        color: #ffffff;
    }

    @media(max-width: 700px) {
        .sidebar {
            width: 70px;
            padding: 25px 8px;
        }

        .logo {
            font-size: 12px;
            text-align: center;
        }

        .tagline, .menu-title {
            display: none;
        }

        .menu a {
            font-size: 0;
            justify-content: center;
            padding: 14px 5px;
        }
    }
</style>

