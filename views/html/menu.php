<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/inventario_productos/views/home.php" class="app-brand-link">
            <span class="app-brand-logo demo">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Productos KVM</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item active">
            <a href="dashboard_content.php" target="base" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div data-i18n="Layouts">Gestión Productos</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="proveedores/proveedores.views.php" target="base" class="menu-link">
                        <div data-i18n="Blank">Proveedores</div>
                    </a>
                </li>
                 <li class="menu-item">
                    <a href="productos/productos.views.php" target="base" class="menu-link">
                        <div data-i18n="Blank">Productos</div>
                    </a>
                </li>
                 <li class="menu-item">
                    <a href="inventario/inventario.views.php" target="base" class="menu-link">
                        <div data-i18n="Blank">Inventario</div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>
