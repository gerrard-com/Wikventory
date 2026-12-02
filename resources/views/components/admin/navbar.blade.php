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
            <span class="notification-dot"></span>
        </button>
        @if (auth()->check())
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            <span class="profile-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <small>Administrator</small>
            </span>
        @else
            <span class="profile-avatar" aria-hidden="true">PV</span>
            <span class="profile-copy">
                <strong>Pratinjau lokal</strong>
                <small>Mode development</small>
            </span>
        @endif
        <button class="profile-menu-button" type="button" aria-label="Menu profil">
            @include('components.admin.icon', ['name' => 'chevron-down'])
        </button>
    </div>
</header>
