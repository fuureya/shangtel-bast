<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo">
        </div>
        <span class="app-name">{{ config('app.name', 'Laravel') }}</span>
    </div>
    <nav class="sidebar-menu">
        <ul>
            <li>
                <a href="#" data-toggle="submenu">
                    <i class="fas fa-file-alt"></i>
                    <span>Dokumentasi</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('dokumentasi.index') }}">Kelola Dokumentasi</a></li>
                </ul>
            </li>
            <li>
                <a href="#" data-toggle="submenu">
                    <i class="fas fa-file-invoice"></i>
                    <span>BAST</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <ul class="submenu">
                    <li><a href="#">Kelola BAST</a></li>
                </ul>
            </li>
            <li>
                <a href="#" data-toggle="submenu">
                    <i class="fas fa-file-word"></i>
                    <span>Template</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <ul class="submenu">
                    <li><a href="#">Kelola Template</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <button class="btn sidebar-toggle">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>
</div>
