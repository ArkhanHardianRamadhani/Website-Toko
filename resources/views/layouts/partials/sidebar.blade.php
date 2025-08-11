<div class="sidebar sidebar-style-2" data-background-color="dark">
    <div class="sidebar-wrapper">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark" style="margin-bottom: 20px;">
                <a href="index.html" class="logo d-flex align-items-center">
                    <img src="{{ asset('assets/img/shop2.png') }}" alt="logo toko" class="navbar-brand me-2" style="height: 30px;">
                  <span class="text-white ml-3" style="font-size: 25px;">
                    <strong>Toko</strong><span style="font-weight: 300;">In</span>
                  </span>
                </a>
                <div class="nav-toggle">
                  <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                  </button>
                  <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                  </button>
                </div>
                <button class="topbar-toggler more">
                  <i class="gg-more-vertical-alt"></i>
                </button>
              </div>              
          </div>                   
        <div class="sidebar-content">
            <ul class="nav nav-primary">
                <li class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                      <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Inventori</h4>
                </li>
                <li class="nav-item {{ Request::is('barang*') ? 'active' : '' }}">
                    <a href="{{ route('barang.index') }}">
                        <i class="fas fa-box"></i>
                        <p>Barang</p>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('kategori*') ? 'active' : '' }}">
                    <a href="{{ route('kategori.index') }}">
                        <i class="fas fa-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('supplier*') ? 'active' : '' }}">
                    <a href="{{ route('supplier.index') }}">
                        <i class="fas fa-truck"></i>
                        <p>Supplier</p>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('pembeli.*') ? 'active' : '' }}">
                    <a href="{{ route('pembeli.index') }}">
                        <i class="fas fa-users"></i>
                        <p>Pembeli</p>
                    </a>
                </li>
                
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                      <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Transaksi</h4>
                </li>
                
                <li class="nav-item {{ Request::routeIs('pembelian.*') ? 'active' : '' }}">
                    <a href="{{ route('pembelian.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Pembelian</p>
                    </a>
                </li>                
                <li class="nav-item {{ Request::is('penjualan*') ? 'active' : '' }}">
                    <a href="{{ route('penjualan.index') }}">
                        <i class="fas fa-shopping-basket"></i>
                        <p>Penjualan</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>