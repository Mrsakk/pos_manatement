@php
    $storeName = $appSettings['general']['store_name']->value ?? 'POS Store';
    $initialTheme = $appSettings['appearance']['theme']->value ?? 'light';
    $accentColor = $appSettings['appearance']['accent_color']->value ?? '#6366f1';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $storeName)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --primary: {{ $accentColor }};
        --primary-dark: color-mix(in srgb, {{ $accentColor }} 85%, black);
        --primary-light: color-mix(in srgb, {{ $accentColor }} 70%, white);
        --primary-lighter: color-mix(in srgb, {{ $accentColor }} 50%, white);
        --secondary: #64748b;
        --success: #10b981;
        --success-light: #34d399;
        --danger: #ef4444;
        --danger-light: #f87171;
        --warning: #f59e0b;
        --warning-light: #fbbf24;
        --info: #06b6d4;
        --purple: #8b5cf6;
        --pink: #ec4899;
        --dark: #0f172a;
        --dark-light: #1e293b;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --white: #ffffff;
        --sidebar-width: 300px;
        --header-height: 80px;
        --border-radius: 20px;
        --border-radius-lg: 28px;
        --border-radius-sm: 12px;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-md: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-fast: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        --sidebar-bg: linear-gradient(180deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        --bg-main: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
        --bg-card: #ffffff;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --border-color: #e2e8f0;
    }

    /* ===== DARK MODE ===== */
    [data-theme="dark"] {
        --gray-50: #0f172a;
        --gray-100: #1e293b;
        --gray-200: #334155;
        --gray-300: #475569;
        --gray-400: #64748b;
        --gray-500: #94a3b8;
        --gray-600: #cbd5e1;
        --white: #1e293b;
        --dark: #f8fafc;
        --dark-light: #f1f5f9;
        --bg-main: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        --bg-card: #1e293b;
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
        --border-color: #334155;
        --sidebar-bg: linear-gradient(180deg, #020617 0%, #0f172a 50%, #1e293b 100%);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: var(--bg-main);
        color: var(--text-primary);
        line-height: 1.6;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        transition: var(--transition);
    }

    ::selection {
        background: var(--primary);
        color: white;
    }

    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    ::-webkit-scrollbar-track {
        background: var(--gray-100);
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb {
        background: var(--gray-300);
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: var(--gray-400);
    }

    /* ===== LAYOUT ===== */
    .app-wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: var(--sidebar-width);
        background: var(--sidebar-bg);
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        transition: var(--transition);
        overflow: hidden;
    }

    .sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }

    .sidebar-header {
        padding: 32px 24px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        position: relative;
        z-index: 1;
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
        color: white;
    }

    .sidebar-logo-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .sidebar-logo-icon::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
        transform: rotate(45deg);
        transition: all 0.5s;
    }

    .sidebar-logo:hover .sidebar-logo-icon {
        transform: scale(1.08) rotate(3deg);
        box-shadow: 0 12px 28px rgba(99, 102, 241, 0.5);
    }

    .sidebar-logo:hover .sidebar-logo-icon::after {
        left: 100%;
    }

    .sidebar-logo-text {
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #fff, rgba(255,255,255,0.8));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .sidebar-logo-sub {
        font-size: 11px;
        opacity: 0.5;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 500;
    }

    /* Navigation */
    .sidebar-nav {
        flex: 1;
        padding: 20px 16px;
        overflow-y: auto;
        position: relative;
        z-index: 1;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
    }

    .nav-section {
        margin-bottom: 28px;
    }

    .nav-section-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: rgba(255,255,255,0.35);
        padding: 10px 16px;
        margin-bottom: 8px;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 16px;
        color: rgba(255,255,255,0.6);
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin-bottom: 6px;
        position: relative;
        overflow: hidden;
    }

    .nav-item::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        width: 4px;
        height: 0;
        background: linear-gradient(180deg, var(--primary), var(--purple));
        border-radius: 0 6px 6px 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 0 20px var(--primary);
    }

    .nav-item i {
        width: 24px;
        text-align: center;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .nav-item:hover {
        background: rgba(255,255,255,0.08);
        color: white;
        transform: translateX(4px);
    }

    .nav-item:hover::before {
        height: 28px;
    }

    .nav-item:hover i {
        transform: scale(1.1);
        color: var(--primary);
    }

    .nav-item.active {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.25), rgba(139, 92, 246, 0.15));
        color: white;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
    }

    .nav-item.active::before {
        height: 36px;
        width: 4px;
    }

    .nav-item.active i {
        color: var(--primary);
    }

    .nav-item .nav-badge {
        margin-left: auto;
        background: linear-gradient(135deg, var(--danger), #dc2626);
        color: white;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
    }

    .nav-divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        margin: 20px 12px;
    }

    /* Sidebar Footer */
    .sidebar-footer {
        padding: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
        position: relative;
        z-index: 1;
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border-radius: 18px;
        background: rgba(255,255,255,0.05);
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .sidebar-user:hover {
        background: rgba(255,255,255,0.1);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .sidebar-user-avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--success), #059669);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .sidebar-user-info {
        flex: 1;
    }

    .sidebar-user-name {
        font-size: 15px;
        font-weight: 700;
        color: white;
        margin-bottom: 2px;
    }

    .sidebar-user-role {
        font-size: 12px;
        color: rgba(255,255,255,0.5);
        font-weight: 500;
    }

    .sidebar-footer-actions {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    .sidebar-footer-actions .btn {
        flex: 1;
        padding: 12px 14px;
        border-radius: 14px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08);
        color: rgba(255,255,255,0.7);
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .sidebar-footer-actions .btn:hover {
        background: rgba(255,255,255,0.12);
        color: white;
        transform: translateY(-2px);
    }

    .sidebar-footer-actions .btn i {
        margin-right: 6px;
    }

    /* ===== MAIN CONTENT ===== */
    .main-wrapper {
        flex: 1;
        margin-left: var(--sidebar-width);
        min-height: 100vh;
        transition: var(--transition);
    }

    /* Header */
    .main-header {
        height: var(--header-height);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 40px;
        position: sticky;
        top: 0;
        z-index: 100;
        transition: var(--transition);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .header-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, var(--text-primary), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .header-time {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-secondary);
        padding: 10px 20px;
        background: var(--gray-100);
        border-radius: 14px;
        border: 1px solid var(--border-color);
    }

    .header-icon-btn {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: var(--gray-100);
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .header-icon-btn:hover {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        border-color: transparent;
    }

    .header-icon-btn .badge-dot {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 10px;
        height: 10px;
        background: linear-gradient(135deg, var(--danger), #dc2626);
        border-radius: 50%;
        border: 2px solid var(--bg-card);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    /* User Dropdown */
    .user-dropdown {
        position: relative;
    }

    .user-dropdown-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 16px 8px 8px;
        background: var(--gray-100);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .user-dropdown-btn:hover {
        background: var(--gray-200);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .user-dropdown-avatar {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .user-dropdown-avatar-img {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .dropdown-header-avatar-img {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .user-dropdown-info {
        text-align: left;
    }

    .user-dropdown-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .user-dropdown-role {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .user-dropdown-menu {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: 300px;
        background: var(--bg-card);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        border: 1px solid var(--border-color);
        padding: 10px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px) scale(0.95);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
    }

    .user-dropdown:hover .user-dropdown-menu,
    .user-dropdown-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .dropdown-header {
        padding: 20px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 8px;
        border-radius: 16px 16px 0 0;
    }

    .dropdown-header-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .dropdown-header-avatar {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 22px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
    }

    .dropdown-header-name {
        font-weight: 700;
        font-size: 16px;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .dropdown-header-email {
        font-size: 14px;
        color: var(--text-secondary);
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 14px;
        color: var(--text-primary);
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .dropdown-item:hover {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.05));
        transform: translateX(4px);
    }

    .dropdown-item i {
        width: 22px;
        text-align: center;
        font-size: 16px;
        color: var(--text-secondary);
    }

    .dropdown-item.danger {
        color: var(--danger);
    }

    .dropdown-item.danger:hover {
        background: rgba(239, 68, 68, 0.1);
    }

    .dropdown-divider {
        height: 1px;
        background: var(--border-color);
        margin: 8px 0;
    }

    /* Notifications Dropdown */
    .notification-dropdown {
        position: relative;
    }

    .notification-menu {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: 400px;
        background: var(--bg-card);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        border: 1px solid var(--border-color);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px) scale(0.95);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        overflow: hidden;
    }

    .notification-dropdown:hover .notification-menu,
    .notification-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    }

    .notification-header h6 {
        font-weight: 700;
        margin: 0;
        font-size: 16px;
    }

    .notification-header .badge {
        background: linear-gradient(135deg, var(--danger), #dc2626);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .notification-list {
        max-height: 380px;
        overflow-y: auto;
    }

    .notification-item {
        display: flex;
        gap: 14px;
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .notification-item:hover {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.02));
        transform: translateX(4px);
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 18px;
    }

    .notification-icon.success { background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05)); color: var(--success); }
    .notification-icon.warning { background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05)); color: var(--warning); }
    .notification-icon.info { background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(6,182,212,0.05)); color: var(--info); }
    .notification-icon.danger { background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05)); color: var(--danger); }

    .notification-content {
        flex: 1;
    }

    .notification-title {
        font-weight: 700;
        font-size: 15px;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .notification-text {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 6px;
        line-height: 1.5;
    }

    .notification-time {
        font-size: 12px;
        color: var(--gray-400);
        font-weight: 500;
    }

    .notification-footer {
        padding: 16px 24px;
        text-align: center;
        border-top: 1px solid var(--border-color);
        background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    }

    .notification-footer a {
        color: var(--primary);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .notification-footer a:hover {
        color: var(--primary-dark);
        transform: translateY(-1px);
    }

    /* Main Content Area */
    .main-content {
        padding: 40px;
    }

    /* ===== CARDS ===== */
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .card:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        transform: translateY(-4px);
    }

    .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 24px 28px;
        font-weight: 700;
        font-size: 16px;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-header i {
        color: var(--primary);
        margin-right: 10px;
    }

    .card-body {
        padding: 28px;
    }

    .card-footer {
        background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
        border-top: 1px solid var(--border-color);
        padding: 20px 28px;
    }

    /* ===== STATS CARDS ===== */
    .stats-card {
        background: var(--bg-card);
        border-radius: var(--border-radius-lg);
        padding: 28px;
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid var(--border-color);
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
    }

    .stats-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }

    .stats-card.primary::before { background: linear-gradient(90deg, var(--primary), var(--purple)); }
    .stats-card.success::before { background: linear-gradient(90deg, var(--success), var(--success-light)); }
    .stats-card.warning::before { background: linear-gradient(90deg, var(--warning), var(--warning-light)); }
    .stats-card.danger::before { background: linear-gradient(90deg, var(--danger), var(--danger-light)); }
    .stats-card.info::before { background: linear-gradient(90deg, var(--info), #22d3ee); }
    .stats-card.purple::before { background: linear-gradient(90deg, var(--purple), #a78bfa); }

    .stats-icon {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .stats-card.primary .stats-icon { background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(139,92,246,0.1)); color: var(--primary); }
    .stats-card.success .stats-icon { background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(52,211,153,0.1)); color: var(--success); }
    .stats-card.warning .stats-icon { background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(251,191,36,0.1)); color: var(--warning); }
    .stats-card.danger .stats-icon { background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(248,113,113,0.1)); color: var(--danger); }
    .stats-card.info .stats-icon { background: linear-gradient(135deg, rgba(6,182,212,0.2), rgba(34,211,238,0.1)); color: var(--info); }
    .stats-card.purple .stats-icon { background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(167,139,250,0.1)); color: var(--purple); }

    .stats-label {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .stats-value {
        font-size: 36px;
        font-weight: 900;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 12px;
        letter-spacing: -1px;
    }

    .stats-change {
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 25px;
    }

    .stats-change.up { background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05)); color: var(--success); }
    .stats-change.down { background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05)); color: var(--danger); }

    /* ===== BUTTONS ===== */
    .btn {
        border-radius: var(--border-radius-sm);
        padding: 12px 24px;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: all 0.4s ease;
    }

    .btn:hover::after {
        width: 300px;
        height: 300px;
    }

    .btn i { font-size: 15px; }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(99, 102, 241, 0.45);
        color: white;
    }

    .btn-success {
        background: linear-gradient(135deg, var(--success), #059669);
        color: white;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
    }

    .btn-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(16, 185, 129, 0.45);
        color: white;
    }

    .btn-danger {
        background: linear-gradient(135deg, var(--danger), #dc2626);
        color: white;
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.35);
    }

    .btn-danger:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(239, 68, 68, 0.45);
        color: white;
    }

    .btn-secondary {
        background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
        color: var(--text-primary);
        border: 1px solid var(--border-color);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, var(--gray-200), var(--gray-300));
        color: var(--text-primary);
        transform: translateY(-2px);
    }

    .btn-outline-secondary {
        background: transparent;
        border: 2px solid var(--border-color);
        color: var(--text-secondary);
    }

    .btn-outline-secondary:hover {
        background: var(--gray-100);
        color: var(--text-primary);
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 13px;
    }

    .btn-icon {
        width: 44px;
        height: 44px;
        padding: 0;
        border-radius: 14px;
    }

    /* ===== FORM ELEMENTS ===== */
    .form-label {
        font-weight: 700;
        font-size: 14px;
        color: var(--text-primary);
        margin-bottom: 10px;
        display: block;
    }

    .form-control, .form-select {
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius-sm);
        padding: 14px 18px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15), 0 4px 12px rgba(99, 102, 241, 0.1);
        outline: none;
    }

    .input-group-text {
        background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius-sm);
        padding: 14px 18px;
        color: var(--text-secondary);
    }

    /* ===== TABLES ===== */
    .table {
        margin-bottom: 0;
        color: var(--text-primary);
    }

    .table thead th {
        background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-secondary);
        border: none;
        padding: 18px 20px;
    }

    .table tbody td {
        padding: 18px 20px;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
        font-size: 15px;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.02));
        transform: translateX(4px);
    }

    /* ===== BADGES ===== */
    .badge {
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-primary { background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(99,102,241,0.05)); color: var(--primary); }
    .badge-success { background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05)); color: var(--success); }
    .badge-danger { background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05)); color: var(--danger); }
    .badge-warning { background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05)); color: var(--warning); }
    .badge-info { background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(6,182,212,0.05)); color: var(--info); }
    .badge-secondary { background: linear-gradient(135deg, var(--gray-100), var(--gray-200)); color: var(--text-secondary); }

    /* ===== ALERTS ===== */
    .alert {
        border: none;
        border-radius: var(--border-radius-sm);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-success {
        background: rgba(16,185,129,0.1);
        color: #065f46;
        border-left: 4px solid var(--success);
    }

    .alert-danger {
        background: rgba(239,68,68,0.1);
        color: #991b1b;
        border-left: 4px solid var(--danger);
    }

    /* ===== AVATAR ===== */
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }

    .avatar-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; }
    .avatar-success { background: linear-gradient(135deg, var(--success), #059669); color: white; }
    .avatar-danger { background: linear-gradient(135deg, var(--danger), #dc2626); color: white; }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: var(--gray-100);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: var(--gray-400);
    }

    .empty-state-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .empty-state-text {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 24px;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        padding-bottom: 28px;
        border-bottom: 2px solid var(--border-color);
        position: relative;
    }

    .page-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 120px;
        height: 2px;
        background: linear-gradient(90deg, var(--primary), var(--purple));
    }

    .page-title {
        font-size: 32px;
        font-weight: 900;
        color: var(--text-primary);
        letter-spacing: -1px;
        margin: 0;
        background: linear-gradient(135deg, var(--text-primary), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        font-size: 15px;
        color: var(--text-secondary);
        margin-top: 6px;
        font-weight: 500;
    }

    /* ===== SWITCH TOGGLE ===== */
    .form-switch .form-check-input {
        width: 48px;
        height: 26px;
        border-radius: 13px;
        cursor: pointer;
    }

    .form-switch .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    /* ===== LIST GROUP ===== */
    .list-group-item {
        border: none;
        border-bottom: 1px solid var(--border-color);
        padding: 16px 20px;
        transition: var(--transition);
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .list-group-item:hover {
        background: var(--gray-50);
    }

    /* ===== PAGINATION ===== */
    .pagination {
        gap: 4px;
    }

    .page-link {
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-secondary);
        background: var(--gray-100);
        margin: 0 2px;
    }

    .page-link:hover {
        background: var(--primary);
        color: white;
    }

    .page-item.active .page-link {
        background: var(--primary);
        color: white;
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .animate-slide-in {
        animation: slideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .animate-scale-in {
        animation: scaleIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1200px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .main-wrapper {
            margin-left: 0;
        }
        
        .sidebar.show {
            transform: translateX(0);
        }

        .mobile-menu-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }

    /* ===== MOBILE MENU ===== */
    .mobile-menu-toggle {
        display: none;
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1001;
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border: none;
        font-size: 20px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
        transition: all 0.3s ease;
    }

    .mobile-menu-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 28px rgba(99, 102, 241, 0.5);
    }

    /* ===== PRINT ===== */
    @media print {
        .sidebar, .header-right, .btn, form, .mobile-menu-toggle {
            display: none !important;
        }
        
        .main-wrapper {
            margin-left: 0;
        }
    }
</style>

    @yield('styles')
</head>
<body>
    @auth
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-logo">
                    <div class="sidebar-logo-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div>
                        <div class="sidebar-logo-text">អាចារ្យ កាហ្វេរ</div>
                        <div class="sidebar-logo-sub">Management</div>
                    </div>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main Menu</div>
                    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('pos.index') }}" class="nav-item {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span>POS / Sales</span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                        <i class="fas fa-receipt"></i>
                        <span>Orders</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        <span>Products</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Categories</span>
                    </a>
                    <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Customers</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Analytics</div>
                    <a href="{{ route('reports.daily') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </div>

                <div class="nav-divider"></div>

                <div class="nav-section">
                    <div class="nav-section-title">Settings</div>
                    <a href="{{ route('profile') }}" class="nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i>
                        <span>Profile</span>
                    </a>
                    <a href="{{ route('settings') }}" class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </nav>
            
            <div class="sidebar-footer">
                {{-- <div class="sidebar-user" onclick="window.location.href='{{ route('profile') }}'">
                    <div class="sidebar-user-avatar">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                        <div class="sidebar-user-role">Administrator</div>
                    </div>
                </div> --}}
                <div class="sidebar-footer-actions">
                    <a href="{{ route('settings') }}" class="btn" title="Settings">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn" title="Logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="main-wrapper">
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <header class="main-header">
                <div class="header-left">
                    <h1 class="header-title">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="header-right">
                    <span class="header-time">
                        <i class="fas fa-clock me-1"></i>
                        {{ now()->format('D, M d, Y') }}
                    </span>
                    
                    <!-- Notifications -->
                    <div class="notification-dropdown">
                        <button class="header-icon-btn" id="notificationBtn">
                            <i class="fas fa-bell"></i>
                            <span class="badge-dot"></span>
                        </button>
                        <div class="notification-menu" id="notificationMenu">
                            <div class="notification-header">
                                <h6><i class="fas fa-bell me-2"></i>Notifications</h6>
                                <span class="badge">3 New</span>
                            </div>
                            <div class="notification-list">
                                <div class="notification-item">
                                    <div class="notification-icon success">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">Sale Completed</div>
                                        <div class="notification-text">Order #{{ rand(1000,9999) }} was completed successfully.</div>
                                        <div class="notification-time">{{ now()->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <div class="notification-icon warning">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">Low Stock Alert</div>
                                        <div class="notification-text">5 products are running low on stock.</div>
                                        <div class="notification-time">{{ now()->subHours(2)->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <div class="notification-icon info">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">New Customer</div>
                                        <div class="notification-text">A new customer registered today.</div>
                                        <div class="notification-time">{{ now()->subDays(1)->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="notification-footer">
                                <a href="#">View All Notifications</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button class="header-icon-btn" id="darkModeToggle" title="Toggle Dark Mode">
                        <i class="fas fa-moon"></i>
                    </button>
                    
                    <!-- User Dropdown -->
                    <div class="user-dropdown">
                        <button class="user-dropdown-btn">
                            @if(auth()->user()->profile_image)
                                <img src="{{ Storage::url(auth()->user()->profile_image) }}" alt="Profile" class="user-dropdown-avatar-img">
                            @else
                                <div class="user-dropdown-avatar">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="user-dropdown-info">
                                <div class="user-dropdown-name">{{ auth()->user()->name }}</div>
                                <div class="user-dropdown-role">Administrator</div>
                            </div>
                            <i class="fas fa-chevron-down" style="color: var(--text-secondary); font-size: 12px;"></i>
                        </button>
                        <div class="user-dropdown-menu">
                            <div class="dropdown-header">
                                <div class="dropdown-header-info">
                                    @if(auth()->user()->profile_image)
                                        <img src="{{ Storage::url(auth()->user()->profile_image) }}" alt="Profile" class="dropdown-header-avatar-img">
                                    @else
                                        <div class="dropdown-header-avatar">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="dropdown-header-name">{{ auth()->user()->name }}</div>
                                        <div class="dropdown-header-email">{{ auth()->user()->email }}</div>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('profile') }}" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>My Profile</span>
                            </a>
                            <a href="{{ route('settings') }}" class="dropdown-item">
                                <i class="fas fa-cog"></i>
                                <span>Settings</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-item danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </div>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show animate-fade-in" role="alert">
                        <i class="fas fa-check-circle"></i>
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show animate-fade-in" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        // Dark Mode Toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        // Check saved preference or default from settings
        const savedTheme = localStorage.getItem('darkMode');
        const defaultTheme = '{{ $initialTheme }}';
        
        if (savedTheme === 'true' || (savedTheme === null && defaultTheme === 'dark')) {
            body.setAttribute('data-theme', 'dark');
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
        
        darkModeToggle.addEventListener('click', function() {
            if (body.getAttribute('data-theme') === 'dark') {
                body.removeAttribute('data-theme');
                localStorage.setItem('darkMode', 'false');
                darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            } else {
                body.setAttribute('data-theme', 'dark');
                localStorage.setItem('darkMode', 'true');
                darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            }
        });

        // Notification Dropdown
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationMenu = document.getElementById('notificationMenu');
        
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationMenu.classList.toggle('show');
        });

        document.addEventListener('click', function() {
            notificationMenu.classList.remove('show');
        });

        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                if (sidebar.classList.contains('show')) {
                    mobileMenuToggle.innerHTML = '<i class="fas fa-times"></i>';
                } else {
                    mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', function(e) {
                if (sidebar.classList.contains('show') && 
                    !sidebar.contains(e.target) && 
                    !mobileMenuToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                    mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
