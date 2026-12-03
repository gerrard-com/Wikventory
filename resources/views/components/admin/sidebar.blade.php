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
        @php
            $user = auth()->user();
            $isStaff = in_array($user?->role, ['admin', 'guru_pembimbing', 'guru'], true);

            $navigation = [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'home', 'visible' => $isStaff],
                ['label' => 'Barang Tersedia', 'icon' => 'boxes', 'route' => 'available-items', 'visible' => true],
                ['label' => 'Peminjaman Saya', 'icon' => 'borrow', 'route' => 'user.borrowings', 'visible' => ! $isStaff],
                ['label' => 'Inventaris', 'icon' => 'boxes', 'route' => 'inventories', 'visible' => $isStaff],
                ['label' => 'Kategori', 'icon' => 'category', 'route' => 'categories', 'visible' => $isStaff],
                ['label' => 'Manajemen Stok', 'icon' => 'stock', 'route' => 'stock-transactions', 'visible' => $isStaff],
                ['label' => 'Peminjaman', 'icon' => 'borrow', 'route' => 'borrowings', 'visible' => $isStaff],
                ['label' => 'Pengembalian', 'icon' => 'returns', 'route' => 'returns', 'visible' => $isStaff],
                ['label' => 'Maintenance', 'icon' => 'maintenance', 'route' => 'maintenances', 'visible' => $isStaff],
                ['label' => 'Laporan', 'icon' => 'report', 'route' => 'reports', 'visible' => $isStaff],
                ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'settings', 'visible' => $isStaff],
            ];
        @endphp

        <p class="sidebar-label">{{ $isStaff ? 'MENU ADMIN' : 'MENU' }}</p>

        @foreach ($navigation as $item)
            @continue(! $item['visible'])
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
        <span class="help-copy">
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
