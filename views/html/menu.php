<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/inventario_productos/views/home.php" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Productos KVM</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item active">
            <a href="/inventario_productos/views/home.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Gestión</span>
        </li>
        <li class="menu-item">
            <a href="/inventario_productos/views/proveedores/proveedores.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div data-i18n="Basic">Proveedores</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="/inventario_productos/views/productos/productos.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-box"></i>
                <div data-i18n="Basic">Productos</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="/inventario_productos/views/inventario/inventario.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-archive"></i>
                <div data-i18n="Basic">Inventario</div>
            </a>
        </li>
    </ul>
</aside>
<div class="layout-page">