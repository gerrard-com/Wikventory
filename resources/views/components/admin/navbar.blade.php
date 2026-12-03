<header class="admin-topbar">
    <button class="mobile-menu-button" type="button" aria-label="Buka navigasi" aria-controls="admin-sidebar" aria-expanded="false" data-sidebar-toggle>
        @include('components.admin.icon', ['name' => 'menu'])
    </button>

    <div class="breadcrumb">
        <span>Wikventory</span>
        <span class="breadcrumb-chevron">@include('components.admin.icon', ['name' => 'chevron-right'])</span>
        <strong>@yield('breadcrumb', 'Dashboard')</strong>
    </div>

    <div class="topbar-profile">
        <button class="notification-button" type="button" aria-label="Notifikasi">
            @include('components.admin.icon', ['name' => 'bell'])
        </button>
        @if (auth()->check())
            @php
                $roleLabels = ['admin' => 'Administrator', 'guru_pembimbing' => 'Guru Pembimbing', 'guru' => 'Guru', 'siswa' => 'Siswa'];
            @endphp
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            <span class="profile-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ $roleLabels[auth()->user()->role] ?? auth()->user()->role }}</small>
            </span>
        @else
            <span class="profile-avatar" aria-hidden="true">AS</span>
            <span class="profile-copy">
                <strong>Admin Sarpras</strong>
                <small>SMK Wikrama Bogor</small>
            </span>
        @endif
        <button class="profile-menu-button" type="button" aria-label="Menu profil">
            @include('components.admin.icon', ['name' => 'chevron-down'])
        </button>
    </div>
</header>
