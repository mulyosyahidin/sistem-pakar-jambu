<nav class="flex-none navbar navbar-vertical navbar-expand-lg navbar-light bg-transparent show vh-lg-100 px-0 py-2"
     id="sidebar">
    <div class="container-fluid px-3 px-md-4 px-lg-6">
        <button class="navbar-toggler ms-n2" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarCollapse" aria-controls="sidebarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand d-inline-flex align-items-center gap-3 py-lg-1 mb-lg-5" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/icon.svg') }}" class="h-rem-10 w-rem-10 rounded-circle" alt="Logo Pakar Jambu Kristal">
            <span class="d-flex flex-column lh-sm">
                <span class="fw-bolder text-heading">Pakar Jambu</span>
                <span class="text-xs text-muted fw-semibold">Kristal</span>
            </span>
        </a>
        <div class="navbar-user d-lg-none">
            <div class="dropdown">
                <a class="d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown"
                   aria-haspopup="false" aria-expanded="false">
                    <div>
                        <div class="avatar avatar-sm text-bg-secondary rounded-circle">
                            <img src="{{ auth()->user()->profilePictureUrl }}" alt="{{ auth()->user()->name }}">
                        </div>
                    </div>
                    <div class="d-none d-sm-block ms-3">
                        <span class="h6">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="d-none d-md-block ms-md-2">
                        <i class="bi bi-chevron-down text-muted text-xs"></i>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="dropdown-header">
                        <span class="d-block text-sm text-muted mb-1">Login sebagai</span>
                        <span class="d-block text-heading fw-semibold">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('profil.edit') }}">
                        <i class="bi bi-pencil me-3"></i> Edit Profil
                    </a>
                    <a class="dropdown-item logout-link" href="#">
                        <i class="bi bi-box-arrow-right me-3"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse overflow-x-hidden" id="sidebarCollapse">
            <ul class="navbar-nav">
                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-house-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Master Data Group -->
                <li class="nav-item my-2 mt-4">
                    <div class="navbar-heading text-muted fw-bold text-xs px-3">
                        Master Data
                    </div>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.hama.*') }}" href="{{ route('admin.hama.index') }}">
                        <i class="bi bi-bug-fill"></i>
                        <span>Hama</span>
                    </a>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass(['admin.gejala.*', 'admin.kategori-gejala.*']) }}" href="{{ route('admin.gejala.index') }}">
                        <i class="bi bi-list-check"></i>
                        <span>Gejala</span>
                    </a>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.solusi.*') }}" href="{{ route('admin.solusi.index') }}">
                        <i class="bi bi-lightbulb-fill"></i>
                        <span>Solusi</span>
                    </a>
                </li>

                <!-- Pakar Group -->
                <li class="nav-item my-2 mt-5">
                    <div class="navbar-heading text-muted fw-bold text-xs px-3">
                        Pakar
                    </div>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.basis-pengetahuan.*') }}" href="{{ route('admin.basis-pengetahuan.index') }}">
                        <i class="bi bi-diagram-3-fill"></i>
                        <span>Basis Pengetahuan</span>
                    </a>
                </li>

                <!-- User Group -->
                <li class="nav-item my-2 mt-5">
                    <div class="navbar-heading text-muted fw-bold text-xs px-3">
                        User
                    </div>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.users.*') }}" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Users</span>
                    </a>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.diagnosa.*') }}" href="{{ route('admin.diagnosa.index') }}">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                        <span>Diagnosa</span>
                    </a>
                </li>

                <!-- Sistem Group -->
                <li class="nav-item my-2 mt-5">
                    <div class="navbar-heading text-muted fw-bold text-xs px-3">
                        Sistem
                    </div>
                </li>

                <li class="nav-item my-1">
                    <a class="nav-link d-flex align-items-center rounded-pill {{ activeClass('admin.backup.*') }}" href="{{ route('admin.backup.index') }}">
                        <i class="bi bi-database-fill-down"></i>
                        <span>Backup</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
