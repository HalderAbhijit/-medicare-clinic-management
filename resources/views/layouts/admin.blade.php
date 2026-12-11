<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | MediCare</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">

            <div class="admin-brand">
                <div class="admin-brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>

                <div>
                    <h4>MediCare</h4>
                    <span>ADMINISTRATION</span>
                </div>
            </div>

            <div class="sidebar-label">MAIN MENU</div>

            <nav class="admin-nav">

                <a href="{{ route('admin.dashboard') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-label">CLINIC MANAGEMENT</div>

                <a href="{{ route('admin.appointments.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar-check"></i>
                    <span>Appointments</span>
                </a>

                <a href="{{ route('admin.billing.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.billing.*') ? 'active' : '' }}">

                    <i class="bi bi-receipt"></i>
                    <span>Billing &amp; Invoices</span>
                </a>

                <a href="{{ route('admin.expenses.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Expense Management</span>
                </a>

                <a href="{{ route('admin.profit-loss.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.profit-loss.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Profit &amp; Loss</span>
                </a>

                <a href="{{ route('admin.patients.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">

                    <i class="bi bi-person-vcard"></i>
                    <span>Patients</span>
                </a>

                <a href="{{ route('admin.doctors.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">

                    <i class="bi bi-people"></i>
                    <span>Doctors</span>
                </a>

                <a href="{{ route('admin.services.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">

                    <i class="bi bi-clipboard2-pulse"></i>
                    <span>Services</span>
                </a>

                <a href="{{ route('admin.enquiries.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Patient Enquiries</span>
                </a>
                <div class="sidebar-label">USER MANAGEMENT</div>

                <a href="{{ route('admin.users.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>User Directory</span>
                </a>

                <div class="sidebar-label">WEBSITE MANAGEMENT</div>

                <a href="{{ route('admin.faqs.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <i class="bi bi-question-circle"></i>
                    <span>FAQs</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Clinic Settings</span>
                </a>

            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-footer-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <strong>Secure Admin Panel</strong>
                    <small>MediCare Management</small>
                </div>
            </div>

        </aside>


        <!-- Main Area -->
        <div class="admin-main">

            <!-- Topbar -->
            <header class="admin-topbar">

                <div class="d-flex align-items-center gap-3">

                    <button class="admin-menu-toggle" id="adminMenuToggle" type="button">
                        <i class="bi bi-list"></i>
                    </button>

                    <div>
                        <h5>@yield('page-heading', 'Dashboard')</h5>
                        <small>@yield('page-subtitle', 'Clinic management overview')</small>
                    </div>

                </div>

                <div class="admin-user-area">

                    <div class="admin-user-avatar">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="admin-user-details">
                        <strong>{{ auth()->user()?->name ?? 'Administrator' }}</strong>
                        <small>Administrator</small>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="admin-logout">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>

                </div>

            </header>


            <!-- Page Content -->
            <main class="admin-content">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>

            <footer class="admin-footer">
                © {{ date('Y') }} MediCare Clinic. All rights reserved.
            </footer>

        </div>

    </div>

</body>

</html>