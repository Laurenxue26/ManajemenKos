144ini  k<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #241b22;
        color: #f5edf0;
        padding: 26px 16px;
        overflow-y: auto;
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

    .sidebar-open-btn:hover {
        background: #f4e7ec;
    }

    body.sidebar-collapsed .sidebar-open-btn {
        display: inline-flex;
    }

    .owner-brand-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 14px 28px;
    }

    .owner-brand-row .logo {
        padding: 0;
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
        flex-shrink: 0;
        transition: .2s;
    }

    .sidebar-toggle-btn:hover {
        background: #704456;
    }

    .logo {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: 3px;
        padding: 0 14px 28px;
    }

    .menu-title {
        color: #9f8995;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        padding: 16px 14px 8px;
    }

    .menu a {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #c8b8c1;
        padding: 11px 14px;
        border-radius: 9px;
        margin-bottom: 5px;
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.3;
        white-space: nowrap;
        transition: 0.2s;
    }

    .menu a.active,
    .menu a:hover {
        background: #704456;
        color: white;
    }

    .main {
        margin-left: 250px;
        padding: 35px 40px;
    }

    @media(max-width: 700px) {
        .sidebar {
            width: 70px;
            padding: 25px 8px;
        }

        .logo {
            font-size: 12px;
            padding: 10px 0 30px;
            text-align: center;
        }

        .menu-title {
            display: none;
        }

        .menu a {
            font-size: 0;
            text-align: center;
            padding: 15px 5px;
        }

        .main {
            margin-left: 70px;
            padding: 22px 15px;
        }
    }
</style>