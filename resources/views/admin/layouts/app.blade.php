<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin Dashboard') — Pearlcon Rail Services</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    :root {
      --navy: #0D1F3C;
      --navy-mid: #162A4A;
      --navy-light: #1F3963;
      --orange: #E98423;
      --orange-dark: #D17014;
      --bg: #F1F5F9;
      --surface: #FFFFFF;
      --text: #0F172A;
      --muted: #64748B;
      --border: #E2E8F0;
      --success: #16A34A;
      --danger: #DC2626;
      --warning: #D97706;
      --info: #2563EB;
      --sidebar-w: 256px;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Space Grotesk', sans-serif; }
    body { background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }
    a { color: inherit; text-decoration: none; }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      background: var(--navy);
      color: #E2E8F0;
      position: fixed;
      top: 0; left: 0; bottom: 0;
      display: flex;
      flex-direction: column;
      z-index: 50;
      transition: transform 0.25s ease;
    }
    .sidebar__brand {
      padding: 20px 20px 18px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .sidebar__brand img { height: 38px; width: auto; max-width: 190px; object-fit: contain; }
    .sidebar__brand-text { display: flex; flex-direction: column; }
    .sidebar__brand-title { font-size: 16px; font-weight: 700; color: #FFF; letter-spacing: 0.02em; }
    .sidebar__brand-title span { color: var(--orange); }
    .sidebar__brand-sub { font-size: 11px; color: #94A3B8; letter-spacing: 0.08em; text-transform: uppercase; margin-top: 2px; }
    .sidebar__nav { flex: 1; overflow-y: auto; padding: 16px 12px; display: flex; flex-direction: column; gap: 4px; }
    .sidebar__label { font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.1em; color: #64748B; padding: 12px 12px 6px; font-weight: 700; }
    .sidebar__link {
      display: flex; align-items: center; gap: 12px;
      padding: 11px 14px; border-radius: 9px;
      font-size: 14px; font-weight: 500; color: #CBD5E1;
      transition: all 0.18s ease;
    }
    .sidebar__link i { width: 18px; text-align: center; font-size: 15px; }
    .sidebar__link:hover { background: var(--navy-mid); color: #FFFFFF; }
    .sidebar__link.is-active { background: var(--orange); color: var(--navy); font-weight: 700; }
    .sidebar__badge {
      margin-left: auto;
      background: rgba(233,132,35,0.2); color: #FDBA74;
      font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;
    }
    .sidebar__link.is-active .sidebar__badge { background: rgba(13,31,60,0.2); color: var(--navy); }
    .sidebar__footer { padding: 14px 12px; border-top: 1px solid rgba(255,255,255,0.08); display: flex; flex-direction: column; gap: 6px; }
    .sidebar__logout {
      width: 100%; border: none; background: rgba(239,68,68,0.12); color: #FCA5A5;
      display: flex; align-items: center; gap: 10px; padding: 10px 14px;
      border-radius: 9px; cursor: pointer; font-size: 14px; font-weight: 600;
      transition: background 0.18s ease;
    }
    .sidebar__logout:hover { background: rgba(239,68,68,0.25); color: #FFFFFF; }

    /* Main Content */
    .main-wrap { margin-left: var(--sidebar-w); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar {
      background: var(--surface); border-bottom: 1px solid var(--border);
      padding: 14px 28px; display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 30; gap: 16px;
    }
    .topbar__left { display: flex; align-items: center; gap: 14px; }
    .topbar__toggle { display: none; border: 1px solid var(--border); background: #FFF; padding: 8px 11px; border-radius: 8px; cursor: pointer; color: var(--navy); }
    .topbar__title { font-size: 20px; font-weight: 700; color: var(--navy); }
    .topbar__user { display: flex; align-items: center; gap: 10px; }
    .topbar__avatar {
      width: 36px; height: 36px; border-radius: 50%; background: var(--navy); color: var(--orange);
      display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;
    }
    .topbar__meta { line-height: 1.25; }
    .topbar__name { font-size: 13.5px; font-weight: 700; color: var(--navy); }
    .topbar__role { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; }
    .content { padding: 26px 28px 40px; flex: 1; }

    /* Alerts */
    .alert { padding: 13px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
    .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
    .alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }

    /* Cards */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 24px; }
    .stat-card {
      background: var(--surface); border: 1px solid var(--border); border-radius: 12px;
      padding: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px;
      box-shadow: 0 1px 3px rgba(15,23,42,0.04);
    }
    .stat-card__label { font-size: 12.5px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; }
    .stat-card__value { font-size: 28px; font-weight: 700; color: var(--navy); margin-top: 4px; line-height: 1.1; }
    .stat-card__sub { font-size: 12px; color: var(--muted); margin-top: 4px; }
    .stat-card__icon {
      width: 48px; height: 48px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;
    }
    .ic-orange { background: rgba(233,132,35,0.14); color: var(--orange-dark); }
    .ic-navy { background: rgba(13,31,60,0.1); color: var(--navy); }
    .ic-green { background: rgba(22,163,74,0.12); color: var(--success); }
    .ic-blue { background: rgba(37,99,235,0.12); color: var(--info); }

    .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 1px 3px rgba(15,23,42,0.04); margin-bottom: 22px; overflow: hidden; }
    .panel__head { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .panel__title { font-size: 16px; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 8px; }
    .panel__body { padding: 20px; }

    /* Buttons */
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 7px;
      padding: 9px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 600;
      border: 1px solid transparent; cursor: pointer; transition: all 0.16s ease; white-space: nowrap;
    }
    .btn-primary { background: var(--orange); color: var(--navy); }
    .btn-primary:hover { background: var(--orange-dark); color: #FFF; }
    .btn-navy { background: var(--navy); color: #FFF; }
    .btn-navy:hover { background: var(--navy-light); }
    .btn-outline { background: #FFF; border-color: var(--border); color: var(--navy); }
    .btn-outline:hover { background: #F8FAFC; border-color: #CBD5E1; }
    .btn-danger { background: #FEE2E2; color: #B91C1C; border-color: #FECACA; }
    .btn-danger:hover { background: #DC2626; color: #FFF; }
    .btn-sm { padding: 6px 11px; font-size: 12.5px; }

    /* Icon action buttons */
    .actions { display: inline-flex; align-items: center; gap: 6px; }
    .icon-btn {
      width: 32px; height: 32px; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center;
      border: 1px solid var(--border); background: #FFF; cursor: pointer; font-size: 13px; transition: all 0.15s ease;
    }
    .icon-btn--view { color: #2563EB; }
    .icon-btn--view:hover { background: #DBEAFE; border-color: #93C5FD; }
    .icon-btn--edit { color: #D97706; }
    .icon-btn--edit:hover { background: #FEF3C7; border-color: #FCD34D; }
    .icon-btn--delete { color: #DC2626; }
    .icon-btn--delete:hover { background: #FEE2E2; border-color: #FCA5A5; }

    /* Tables */
    .table-wrap { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 640px; }
    th, td { text-align: left; padding: 12px 16px; border-bottom: 1px solid var(--border); font-size: 13.5px; vertical-align: middle; }
    th { background: #F8FAFC; color: var(--muted); font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
    tbody tr:hover { background: #F8FAFC; }
    tbody tr:last-child td { border-bottom: none; }
    .thumb { width: 58px; height: 42px; border-radius: 7px; object-fit: cover; border: 1px solid var(--border); background: #F1F5F9; display: block; }
    .thumb-empty { width: 58px; height: 42px; border-radius: 7px; border: 1px dashed #CBD5E1; background: #F8FAFC; display: inline-flex; align-items: center; justify-content: center; color: #94A3B8; font-size: 14px; }

    /* Badges */
    .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; text-transform: capitalize; border: none; }
    .badge-green { background: #DCFCE7; color: #166534; }
    .badge-red { background: #FEE2E2; color: #991B1B; }
    .badge-amber { background: #FEF3C7; color: #92400E; }
    .badge-blue { background: #DBEAFE; color: #1E40AF; }
    .badge-slate { background: #E2E8F0; color: #334155; }
    .badge-btn { cursor: pointer; transition: opacity 0.15s ease; }
    .badge-btn:hover { opacity: 0.82; }

    /* Forms */
    .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
    .form-group { margin-bottom: 18px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px; }
    .form-control {
      width: 100%; padding: 10px 13px; border: 1px solid #CBD5E1; border-radius: 8px;
      font-size: 14px; color: var(--text); background: #FFF; transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-control:focus { outline: none; border-color: var(--orange); box-shadow: 0 0 0 3px rgba(233,132,35,0.16); }
    textarea.form-control { min-height: 110px; resize: vertical; }
    .form-help { font-size: 12px; color: var(--muted); margin-top: 5px; }
    .form-error { font-size: 12px; color: var(--danger); margin-top: 5px; font-weight: 500; }

    /* Filters bar */
    .filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .filters .form-control { width: auto; min-width: 180px; padding: 8px 12px; font-size: 13px; }

    /* Pagination */
    .pagination-wrap { padding: 14px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .pagination-wrap nav { display: flex; align-items: center; gap: 6px; }
    .pagination-wrap svg { width: 16px; height: 16px; }
    .pagination-links { display: flex; gap: 6px; flex-wrap: wrap; }
    .page-btn { padding: 6px 11px; border: 1px solid var(--border); border-radius: 6px; font-size: 12.5px; color: var(--navy); background: #FFF; }
    .page-btn.is-active { background: var(--navy); color: #FFF; border-color: var(--navy); }
    .page-btn.is-disabled { opacity: 0.45; pointer-events: none; }

    /* Two column grid */
    .split-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    /* Backdrop for mobile sidebar */
    .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 40; }

    @media (max-width: 960px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.is-open { transform: translateX(0); }
      .sidebar-backdrop.is-open { display: block; }
      .main-wrap { margin-left: 0; }
      .topbar__toggle { display: inline-flex; }
      .content { padding: 18px 16px 32px; }
      .topbar { padding: 12px 16px; }
      .split-2, .form-grid { grid-template-columns: 1fr; }
    }
  </style>
  @stack('styles')
</head>
<body>
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- Sidebar -->
  <aside class="sidebar" id="adminSidebar">
    <div class="sidebar__brand">
      <a href="{{ route('admin.dashboard') }}" class="sidebar__brand-text">
        <div class="sidebar__brand-title">PEARLCON <span>RAIL</span></div>
        <div class="sidebar__brand-sub">Admin Control Panel</div>
      </a>
    </div>

    <nav class="sidebar__nav">
      <div class="sidebar__label">Overview</div>
      <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Dashboard</span>
      </a>

      <div class="sidebar__label">Management</div>
      <a href="{{ route('admin.analytics.index') }}" class="sidebar__link {{ request()->routeIs('admin.analytics.*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-chart-line"></i>
        <span>Visitor Analytics</span>
      </a>
      <a href="{{ route('admin.enquiries.index') }}" class="sidebar__link {{ request()->routeIs('admin.enquiries.*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-envelope-open-text"></i>
        <span>Enquiries</span>
        @php
          $navNewEnq = 0;
          try { $navNewEnq = \App\Models\Enquiry::where('status', 'new')->count(); } catch (\Throwable $e) {}
        @endphp
        @if($navNewEnq > 0)
          <span class="sidebar__badge">{{ $navNewEnq }}</span>
        @endif
      </a>
      <a href="{{ route('admin.blogs.index') }}" class="sidebar__link {{ request()->routeIs('admin.blogs.*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-newspaper"></i>
        <span>Blogs</span>
      </a>

      <div class="sidebar__label">System</div>
      <a href="{{ route('admin.users.index') }}" class="sidebar__link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-user-shield"></i>
        <span>Admin Users</span>
      </a>
      <a href="{{ route('database.setup') }}" target="_blank" class="sidebar__link">
        <i class="fa-solid fa-database"></i>
        <span>Database Setup</span>
      </a>
    </nav>

    <div class="sidebar__footer">
      <a href="{{ route('home') }}" target="_blank" class="sidebar__link">
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
        <span>View Website</span>
      </a>
      <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="sidebar__logout">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Logout</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="main-wrap">
    <header class="topbar">
      <div class="topbar__left">
        <button type="button" class="topbar__toggle" id="sidebarToggle" aria-label="Toggle Menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="topbar__title">@yield('page_title', 'Dashboard')</h1>
      </div>
      <div class="topbar__user">
        <div class="topbar__avatar">
          {{ strtoupper(substr(session('admin_user_name', 'A'), 0, 1)) }}
        </div>
        <div class="topbar__meta">
          <div class="topbar__name">{{ session('admin_user_name', 'Admin') }}</div>
          <div class="topbar__role">{{ str_replace('_', ' ', session('admin_user_role', 'admin')) }}</div>
        </div>
      </div>
    </header>

    <main class="content">
      @if(session('success'))
        <div class="alert alert-success">
          <i class="fa-solid fa-circle-check"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-error">
          <i class="fa-solid fa-circle-exclamation"></i>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-error" style="align-items:flex-start;">
          <i class="fa-solid fa-triangle-exclamation" style="margin-top:2px;"></i>
          <div>
            <strong>Please fix the following errors:</strong>
            <ul style="margin-top:4px;padding-left:18px;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    (function () {
      const toggle = document.getElementById('sidebarToggle');
      const sidebar = document.getElementById('adminSidebar');
      const backdrop = document.getElementById('sidebarBackdrop');
      function closeMenu() {
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-open');
      }
      if (toggle) {
        toggle.addEventListener('click', function () {
          sidebar.classList.toggle('is-open');
          backdrop.classList.toggle('is-open');
        });
      }
      if (backdrop) {
        backdrop.addEventListener('click', closeMenu);
      }
    })();
  </script>
  @stack('scripts')
</body>
</html>
