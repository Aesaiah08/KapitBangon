<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — KapItBangon CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #fff8ec; --navy: #14306a; --red: #e5483a; --gold: #ffbf2f;
            --ink: #1a2d57; --muted: #5d6a8a; --line: #f0dcc0; --bg: #fdf6eb;
            --sidebar-w: 250px; --topbar-h: 60px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body { font-family: 'DM Sans', sans-serif; color: var(--ink); background: var(--bg); font-size: 14px; }
        a { color: var(--navy); text-decoration: none; }
        a:hover { color: var(--red); }

        /* Sidebar */
        .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-w); height: 100vh; background: var(--navy); color: #fff; display: flex; flex-direction: column; z-index: 100; overflow-y: auto; }
        .sidebar-brand { display: flex; align-items: center; gap: 10px; padding: 20px 22px; font-weight: 800; font-size: 16px; letter-spacing: -.4px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-brand .flower { display: grid; place-items: center; width: 32px; height: 32px; background: rgba(229,72,58,.85); border-radius: 50%; font-size: 18px; flex-shrink: 0; }
        .sidebar nav { flex: 1; padding: 12px 0; }
        .sidebar nav a, .sidebar nav button { display: flex; align-items: center; gap: 12px; width: 100%; padding: 11px 22px; background: none; border: none; color: rgba(255,255,255,.7); font: inherit; font-size: 13px; font-weight: 500; cursor: pointer; transition: background .15s, color .15s; text-align: left; }
        .sidebar nav a:hover, .sidebar nav button:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar nav a.active { background: rgba(255,255,255,.12); color: #fff; font-weight: 700; border-left: 3px solid var(--gold); }
        .sidebar nav .nav-section { padding: 18px 22px 6px; font-size: 9px; font-weight: 800; letter-spacing: 2px; color: rgba(255,255,255,.35); text-transform: uppercase; }
        .sidebar-footer { padding: 14px 22px; border-top: 1px solid rgba(255,255,255,.1); font-size: 11px; color: rgba(255,255,255,.4); }

        /* Topbar */
        .topbar { position: fixed; top: 0; left: var(--sidebar-w); right: 0; height: var(--topbar-h); background: var(--cream); border-bottom: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; padding: 0 28px; z-index: 90; }
        .topbar h1 { font-family: 'DM Sans', sans-serif; font-size: 17px; font-weight: 700; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 16px; font-size: 13px; color: var(--muted); }
        .topbar-right .user-name { font-weight: 600; color: var(--ink); }

        /* Main content */
        .main { margin-left: var(--sidebar-w); padding-top: var(--topbar-h); min-height: 100vh; }
        .content { padding: 28px; max-width: 1200px; }

        /* Cards & Panels */
        .card { background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 22px; margin-bottom: 20px; }
        .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .card-header h2 { font-size: 15px; font-weight: 700; }

        /* Stats grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 18px 20px; }
        .stat-card .stat-label { font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: var(--muted); text-transform: uppercase; margin-bottom: 6px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 800; color: var(--navy); }
        .stat-card .stat-sub { font-size: 11px; color: var(--muted); margin-top: 2px; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border: none; border-radius: 4px; font: inherit; font-size: 12px; font-weight: 700; cursor: pointer; transition: background .15s, transform .15s; }
        .btn:hover { transform: translateY(-1px); }
        .btn-red { background: var(--red); color: #fff; }
        .btn-red:hover { background: #c9372b; color: #fff; }
        .btn-navy { background: var(--navy); color: #fff; }
        .btn-navy:hover { background: #0e2250; color: #fff; }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-outline { background: none; border: 1px solid var(--line); color: var(--ink); }
        .btn-outline:hover { border-color: var(--navy); }
        .btn-sm { padding: 6px 12px; font-size: 11px; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; color: #fff; }

        /* Tables */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { text-align: left; font-size: 10px; font-weight: 700; letter-spacing: 1px; color: var(--muted); text-transform: uppercase; padding: 10px 12px; border-bottom: 2px solid var(--line); }
        .data-table td { padding: 12px; border-bottom: 1px solid #f5ead8; font-size: 13px; vertical-align: middle; }
        .data-table tr:hover td { background: #fffcf5; }
        .data-table .actions { display: flex; gap: 6px; }

        /* Badges */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 50px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-gray { background: #f3f4f6; color: #374151; }

        /* Forms */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: var(--ink); }
        .form-group .hint { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 4px; font: inherit; font-size: 13px; background: #fff; color: var(--ink); transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(20,48,106,.08); }
        textarea.form-control { resize: vertical; min-height: 120px; }
        select.form-control { appearance: auto; }
        .form-check { display: flex; align-items: center; gap: 8px; }
        .form-check input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--red); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 640px) { .form-row { grid-template-columns: 1fr; } }

        /* Image preview */
        .img-preview { max-width: 200px; max-height: 140px; border-radius: 6px; border: 1px solid var(--line); object-fit: cover; margin-top: 8px; }

        /* Toolbar */
        .toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .toolbar .search-box { flex: 1; min-width: 200px; }

        /* Flash messages */
        .flash { padding: 12px 18px; border-radius: 6px; font-size: 13px; font-weight: 500; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
        .flash-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Validation errors */
        .validation-errors { background: #fee2e2; border: 1px solid #fecaca; border-radius: 6px; padding: 14px 18px; margin-bottom: 18px; }
        .validation-errors p { font-weight: 600; color: #991b1b; margin-bottom: 6px; font-size: 13px; }
        .validation-errors ul { list-style: disc inside; color: #991b1b; font-size: 12px; }

        /* Confirm dialog */
        .confirm-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1000; place-items: center; }
        .confirm-overlay.show { display: grid; }
        .confirm-box { background: #fff; border-radius: 10px; padding: 28px; max-width: 400px; width: 90%; text-align: center; }
        .confirm-box h3 { font-size: 16px; margin-bottom: 8px; }
        .confirm-box p { font-size: 13px; color: var(--muted); margin-bottom: 20px; }
        .confirm-box .confirm-actions { display: flex; justify-content: center; gap: 10px; }

        /* Pagination */
        .pagination-wrap { margin-top: 18px; }
        .pagination-wrap nav span, .pagination-wrap nav a { font-size: 12px; }

        /* Rich text editor container */
        .rich-editor { border: 1px solid var(--line); border-radius: 4px; min-height: 200px; }
        .rich-editor .editor-toolbar { display: flex; gap: 2px; padding: 6px 10px; border-bottom: 1px solid var(--line); background: #fdf9f0; flex-wrap: wrap; }
        .rich-editor .editor-toolbar button { background: none; border: 1px solid transparent; border-radius: 3px; padding: 4px 8px; cursor: pointer; font-size: 13px; color: var(--ink); }
        .rich-editor .editor-toolbar button:hover { background: var(--cream); border-color: var(--line); }
        .rich-editor .editor-body { padding: 14px; min-height: 180px; outline: none; font-size: 14px; line-height: 1.7; }
        .rich-editor .editor-body:focus { background: #fffdf8; }
        .rich-editor .editor-body h1, .rich-editor .editor-body h2, .rich-editor .editor-body h3 { margin: .6em 0 .3em; }
        .rich-editor .editor-body p { margin: 0 0 .6em; }
        .rich-editor .editor-body ul, .rich-editor .editor-body ol { margin: 0 0 .6em 1.5em; }
        .rich-editor .editor-body blockquote { border-left: 3px solid var(--gold); padding-left: 14px; margin: .6em 0; color: var(--muted); }

        /* Empty state */
        .empty-state { text-align: center; padding: 48px 20px; color: var(--muted); }
        .empty-state .empty-icon { font-size: 36px; margin-bottom: 10px; }
        .empty-state h3 { font-size: 16px; color: var(--ink); margin-bottom: 6px; }
        .empty-state p { font-size: 13px; margin-bottom: 16px; }

        /* Responsive sidebar toggle */
        .sidebar-toggle { display: none; background: none; border: none; font-size: 22px; cursor: pointer; color: var(--navy); }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s; }
            .sidebar.open { transform: translateX(0); }
            .sidebar-toggle { display: block; }
            .topbar, .main { margin-left: 0; left: 0; }
            .topbar { left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="flower">✿</span>
            <span>KapItBangon CMS</span>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>

            <div class="nav-section">Content</div>
            @if(auth()->user()->hasPermission('pages.manage'))
            <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">📄 Pages</a>
            @endif
            @if(auth()->user()->hasPermission('news.manage'))
            <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">📰 News & Announcements</a>
            @endif
            @if(auth()->user()->hasPermission('events.manage'))
            <a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">📅 Events</a>
            @endif
            @if(auth()->user()->hasPermission('programs.manage'))
            <a href="{{ route('admin.programs.index') }}" class="{{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">🎯 Programs & Projects</a>
            @endif
            @if(auth()->user()->hasPermission('gallery.manage'))
            <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">🖼️ Gallery</a>
            @endif

            <div class="nav-section">Administration</div>
            @if(auth()->user()->hasPermission('settings.manage'))
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">⚙️ Website Settings</a>
            @endif
            @if(auth()->user()->hasPermission('users.manage'))
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👤 Users</a>
            @endif
            @if(auth()->user()->hasPermission('roles.manage'))
            <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">🔐 Roles & Permissions</a>
            @endif

            <div class="nav-section">Website</div>
            <a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}" target="_blank" rel="noopener">🌐 View Public Site ↗</a>
        </nav>
        <div class="sidebar-footer">KapItBangon CMS v1.0</div>
    </aside>

    {{-- Topbar --}}
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <h1>@yield('title', 'Dashboard')</h1>
        </div>
        <div class="topbar-right">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <span class="badge badge-blue">{{ auth()->user()->role?->label ?? 'No Role' }}</span>
            <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Sign out</button>
            </form>
        </div>
    </header>

    {{-- Main --}}
    <div class="main">
        <div class="content">
            @if(session('success'))
                <div class="flash flash-success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash flash-error">✕ {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="validation-errors">
                    <p>Please fix the following errors:</p>
                    <ul>
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    {{-- Delete confirmation dialog --}}
    <div class="confirm-overlay" id="confirmDialog">
        <div class="confirm-box">
            <h3 id="confirmTitle">Delete this item?</h3>
            <p id="confirmMessage">This action cannot be undone.</p>
            <div class="confirm-actions">
                <button class="btn btn-outline" onclick="hideConfirm()">Cancel</button>
                <form id="confirmForm" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(url, title) {
            document.getElementById('confirmForm').action = url;
            document.getElementById('confirmTitle').textContent = 'Delete "' + title + '"?';
            document.getElementById('confirmDialog').classList.add('show');
        }
        function hideConfirm() {
            document.getElementById('confirmDialog').classList.remove('show');
        }
        document.getElementById('confirmDialog').addEventListener('click', function(e) {
            if (e.target === this) hideConfirm();
        });
    </script>
    @stack('scripts')
</body>
</html>
