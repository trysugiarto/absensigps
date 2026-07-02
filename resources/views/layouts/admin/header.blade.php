     <!-- Custom CSS -->
    <style>
        body {
            background-color: #dee0e3;
        }
    </style>

<header class="navbar navbar-expand-md d-print-none">
    <div class="container-xl">
        <div class="navbar-nav flex-row order-md-last">

            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0"
                   data-bs-toggle="dropdown">

                    <span class="avatar avatar-sm">A</span>

                    <div class="d-none d-xl-block ps-2">
                       <div class="text-reset d-block">
    {{ optional(Auth::guard('admin')->user())->name ?? 'Administrator' }}
</div>
                        <div class="mt-1 small text-secondary">
                            Online
                        </div>
                    </div>

                </a>

                <div class="dropdown-menu dropdown-menu-end">
                    <a href="/profile" class="dropdown-item">
                        Profile
                    </a>
                </div>

            </div>

        </div>
    </div>
</header>