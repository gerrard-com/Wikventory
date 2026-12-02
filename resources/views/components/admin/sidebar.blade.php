<div class="sidebar-scrim" data-sidebar-scrim></div>

<aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi admin">
    <a class="brand" href="{{ route('home') }}">
        <span class="brand-mark">@include('components.admin.icon', ['name' => 'archive'])</span>
        <span class="brand-copy">
            <strong>Wikventory</strong>
            <small>SMK WIKRAMA BOGOR</small>
        </span>
    </a>

    <nav class="sidebar-navigation">
        <p class="sidebar-label">MENU ADMIN</p>
        @php
            $navigation = [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'home'],
                ['label' => 'Inventaris', 'icon' => 'boxes', 'route' => 'inventories'],
                ['label' => 'Kategori', 'icon' => 'category', 'route' => 'categories'],
                ['label' => 'Manajemen Stok', 'icon' => 'stock', 'route' => 'stock-transactions'],
                ['label' => 'Peminjaman', 'icon' => 'borrow', 'route' => 'borrowings'],
                ['label' => 'Pengembalian', 'icon' => 'returns', 'route' => 'returns'],
                ['label' => 'Maintenance', 'icon' => 'maintenance', 'route' => 'maintenances'],
                ['label' => 'Laporan', 'icon' => 'report', 'route' => 'reports'],
                ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'settings'],
            ];
        @endphp

        @foreach ($navigation as $item)
            <a class="sidebar-link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
               href="{{ route($item['route']) }}"
               @if (request()->routeIs($item['route'])) aria-current="page" @endif>
                <span class="sidebar-link-icon">@include('components.admin.icon', ['name' => $item['icon']])</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <a class="help-card" href="mailto:sarpras@smkwikrama.sch.id">
        <span class="help-icon">@include('components.admin.icon', ['name' => 'help'])</span>
        <span>
            <strong>Butuh bantuan?</strong>
            <small>Hubungi ruang sarpras untuk bantuan peminjaman.</small>
        </span>
    </a>

    @if (auth()->check())
        <form class="sidebar-logout-form" method="post" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-logout" type="submit">
                <span class="sidebar-link-icon">@include('components.admin.icon', ['name' => 'logout'])</span>
                <span>Keluar</span>
            </button>
        </form>
    @else
        <a class="sidebar-logout" href="{{ route('login') }}">
            <span class="sidebar-link-icon">@include('components.admin.icon', ['name' => 'logout'])</span>
            <span>Masuk</span>
        </a>
    @endif
</aside>
