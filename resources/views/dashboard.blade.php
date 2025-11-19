@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* Google Fonts - Roboto for Material Design */
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');

    :root {
        --text-color: #212121;
        --secondary-text-color: #757575;
        --border-color: #e0e0e0;
        --hover-bg-color: #f8f8f8;
        --active-bg-color: #f0f0f0;
        --sidebar-width: 250px;
        --sidebar-collapsed-width: 80px;
        --navbar-height: 60px;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f5f5f5; /* Light Grey */
        margin: 0;
        display: flex;
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Main Layout Structure */
    .app-wrapper {
        display: flex;
        width: 100%;
    }

    .sidebar {
        width: var(--sidebar-width);
        background-color: #ffffff;
        box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        position: fixed;
        height: 100%;
        z-index: 1000;
    }

    .main-content-wrapper {
        flex-grow: 1;
        margin-left: var(--sidebar-width);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    /* Collapsed Sidebar State (Desktop) */
    body.sidebar-collapsed .sidebar {
        width: var(--sidebar-collapsed-width);
    }
    body.sidebar-collapsed .main-content-wrapper {
        margin-left: var(--sidebar-collapsed-width);
    }
    body.sidebar-collapsed .sidebar .app-name,
    body.sidebar-collapsed .sidebar .sidebar-menu span,
    body.sidebar-collapsed .sidebar .submenu {
        display: none;
    }
    body.sidebar-collapsed .sidebar .sidebar-header {
        justify-content: center;
    }
    body.sidebar-collapsed .sidebar .sidebar-menu a {
        justify-content: center;
        padding: 12px 0;
    }
    body.sidebar-collapsed .sidebar .sidebar-menu a i {
        margin-right: 0;
    }
    body.sidebar-collapsed .sidebar .sidebar-menu a .submenu-indicator {
        display: none;
    }
    body.sidebar-collapsed .sidebar .sidebar-footer {
        justify-content: center;
    }
    body.sidebar-collapsed .sidebar .sidebar-toggle i {
        transform: rotate(180deg);
    }

    /* Sidebar Header */
    .sidebar-header {
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        border-bottom: 1px solid #eee;
        margin-bottom: 10px;
    }
    .sidebar-header .logo img {
        max-width: 40px;
        height: auto;
        margin-right: 10px;
    }
    .sidebar-header .app-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-color);
        white-space: nowrap;
    }

    /* Sidebar Menu */
    .sidebar-menu {
        flex-grow: 1;
        padding: 0 15px;
    }
    .sidebar-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sidebar-menu li {
        margin-bottom: 5px;
    }
    .sidebar-menu a {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        color: var(--secondary-text-color);
        text-decoration: none;
        border-radius: 8px; /* Rounded corners */
        transition: all 0.2s ease;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }
    .sidebar-menu a i {
        margin-right: 15px;
        width: 20px;
        text-align: center;
        font-size: 1.1rem;
    }
    .sidebar-menu a span {
        white-space: nowrap;
        flex-grow: 1;
    }
    .sidebar-menu a:hover {
        background-color: var(--hover-bg-color);
        color: var(--text-color);
        transform: translateY(-2px); /* Subtle lift effect */
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .sidebar-menu a.active {
        background-color: var(--active-bg-color);
        color: var(--text-color);
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1); /* Subtle shadow for active item */
    }
    .sidebar-menu a.active i {
        color: var(--text-color);
    }

    /* Submenu */
    .sidebar-menu .submenu {
        list-style: none;
        padding: 0;
        margin: 5px 0 5px 0;
        overflow: hidden;
        max-height: 0;
        transition: max-height 0.3s ease-out;
    }
    .sidebar-menu .submenu.show {
        max-height: 500px;
    }
    .sidebar-menu .submenu li {
        margin-bottom: 0;
    }
    .sidebar-menu .submenu a {
        padding: 8px 15px 8px 50px;
        font-size: 0.95rem;
        color: var(--secondary-text-color);
        border-bottom: none; /* No border for submenu items */
        border-radius: 8px; /* Rounded corners for submenu items */
    }
    .sidebar-menu .submenu a:hover {
        background-color: var(--hover-bg-color);
        color: var(--text-color);
        transform: translateY(-2px); /* Subtle lift effect */
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .sidebar-menu .submenu a.active {
        background-color: var(--active-bg-color);
        color: var(--text-color);
        font-weight: 500;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Submenu Indicator */
    .sidebar-menu a .submenu-indicator {
        margin-left: auto;
        transition: transform 0.2s ease;
        font-size: 0.8rem;
    }
    .sidebar-menu a.active .submenu-indicator {
        transform: rotate(90deg);
    }

    /* Sidebar Footer (Toggle Button) */
    .sidebar-footer {
        padding: 10px 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }
    .sidebar-footer .sidebar-toggle {
        background-color: var(--secondary-text-color); /* Neutral grey */
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    .sidebar-footer .sidebar-toggle:hover {
        background-color: #5a6268; /* Darker grey */
    }
    .sidebar-footer .sidebar-toggle i {
        transition: transform 0.3s ease;
    }
    body.sidebar-collapsed .sidebar-footer .sidebar-toggle i {
        transform: rotate(180deg);
    }

    /* Top Navbar */
    .main-navbar {
        height: var(--navbar-height);
        background-color: #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 999;
    }
    .main-navbar .navbar-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-color);
    }
    .main-navbar .dropdown-toggle {
        color: var(--text-color);
    }
    .main-navbar .dropdown-toggle img {
        border: 1px solid #eee;
    }

    /* Content Area */
    .content-area {
        flex-grow: 1;
        padding: 20px;
        background-color: var(--bg-light);
    }

    /* Responsive (Mobile) */
    @media (max-width: 768px) {
        .sidebar {
            left: calc(-1 * var(--sidebar-width));
            box-shadow: 4px 0 8px rgba(0,0,0,0.15);
        }
        .sidebar.active {
            left: 0;
        }
        .main-content-wrapper {
            margin-left: 0;
        }
        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-width);
            left: calc(-1 * var(--sidebar-width));
        }
        body.sidebar-collapsed .main-content-wrapper {
            margin-left: 0;
        }
        .sidebar-header {
            justify-content: flex-start;
        }
        .sidebar-header .app-name {
            display: block;
        }
        .sidebar-menu span {
            display: inline;
        }
        .sidebar-menu a {
            justify-content: flex-start;
        }
        .sidebar-menu a i {
            margin-right: 15px;
        }
        .sidebar-menu a .submenu-indicator {
            display: block;
        }
        .sidebar-footer {
            justify-content: flex-end;
        }
        .sidebar-footer .sidebar-toggle i {
            transform: rotate(0deg);
        }
    }
</style>
@endpush

@section('content')
<div class="app-wrapper">
    @include('components.sidebar')
    <div class="main-content-wrapper">
        @include('components.navbar')
        <div class="content-area">
            <h1>Dashboard Content</h1>
            <p>Welcome to the dashboard!</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const body = document.body;
        const sidebar = document.querySelector('.sidebar');
        const sidebarToggle = document.querySelector('.sidebar-footer .sidebar-toggle');
        const menuItemsWithSubmenu = document.querySelectorAll('.sidebar-menu a[data-toggle="submenu"]');

        // --- Sidebar Toggle Logic ---
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    // Mobile: Toggle active class for overlay
                    sidebar.classList.toggle('active');
                } else {
                    // Desktop: Toggle sidebar-collapsed class on body
                    body.classList.toggle('sidebar-collapsed');
                }
            });
        }

        // --- Submenu Toggle Logic ---
        menuItemsWithSubmenu.forEach(function (item) {
            item.addEventListener('click', function (e) {
                e.preventDefault();
                
                const submenu = this.nextElementSibling;
                if (submenu && submenu.classList.contains('submenu')) {
                    // Toggle 'show' class for CSS transition
                    submenu.classList.toggle('show');
                    this.classList.toggle('active'); // Toggle active class for indicator rotation
                    
                    // Adjust max-height for smooth transition
                    if (submenu.classList.contains('show')) {
                        submenu.style.maxHeight = submenu.scrollHeight + "px";
                    } else {
                        submenu.style.maxHeight = "0";
                    }
                }
            });
        });

        // --- Active Menu Item Logic (on page load) ---
        const currentPath = window.location.pathname;
        const allMenuItems = document.querySelectorAll('.sidebar-menu a');

        allMenuItems.forEach(link => {
            if (link.href && link.href.includes(currentPath) && currentPath !== '/') {
                link.classList.add('active');
                let parentSubmenu = link.closest('.submenu');
                if (parentSubmenu) {
                    parentSubmenu.classList.add('show');
                    parentSubmenu.style.maxHeight = parentSubmenu.scrollHeight + "px";
                    parentSubmenu.previousElementSibling.classList.add('active');
                }
            }
        });

        // --- Initial Sidebar State on Desktop ---
        if (window.innerWidth > 768) {
            body.classList.remove('sidebar-collapsed'); // Ensure it's expanded by default on desktop
        }
    });
</script>
@endpush
