<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library Management')</title>
    <style>
        :root {
            color-scheme: light;
            --accent: #0f766e;
            --accent-dark: #115e59;
            --bg: #f6f8f7;
            --border: #d9e2df;
            --danger: #b42318;
            --muted: #667085;
            --panel: #ffffff;
            --text: #1d2939;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        a { color: inherit; text-decoration: none; }

        button, input, select, textarea {
            font: inherit;
        }

        .app {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            min-height: 100vh;
        }

        .sidebar {
            background: #123c3a;
            color: #eef8f6;
            padding: 24px 18px;
        }

        .brand {
            display: block;
            font-size: 1.15rem;
            font-weight: 800;
            margin-bottom: 28px;
        }

        .nav {
            display: grid;
            gap: 8px;
        }

        .nav a {
            border-radius: 8px;
            color: #cfe5e1;
            display: block;
            font-weight: 650;
            padding: 10px 12px;
        }

        .nav a.active,
        .nav a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .content {
            min-width: 0;
            padding: 28px;
        }

        .page-header {
            align-items: center;
            display: flex;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .page-title h1 {
            font-size: 1.7rem;
            line-height: 1.15;
            margin: 0;
        }

        .page-title p {
            color: var(--muted);
            margin: 6px 0 0;
        }

        .actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            align-items: center;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            font-weight: 700;
            gap: 8px;
            min-height: 40px;
            padding: 8px 14px;
        }

        .btn.primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .btn.danger {
            background: #fff4f2;
            border-color: #f5c0b8;
            color: var(--danger);
        }

        .btn:hover { filter: brightness(0.98); }

        .panel,
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .panel {
            overflow: hidden;
        }

        .panel-header {
            align-items: center;
            border-bottom: 1px solid var(--border);
            display: flex;
            gap: 12px;
            justify-content: space-between;
            padding: 16px 18px;
        }

        .panel-header h2 {
            font-size: 1rem;
            margin: 0;
        }

        .panel-body {
            padding: 18px;
        }

        .grid {
            display: grid;
            gap: 16px;
        }

        .stats {
            grid-template-columns: repeat(6, minmax(0, 1fr));
            margin-bottom: 16px;
        }

        .two-col {
            grid-template-columns: minmax(0, 1.4fr) minmax(320px, 0.8fr);
        }

        .card {
            padding: 16px;
        }

        .stat-label,
        .meta,
        .empty {
            color: var(--muted);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            margin-top: 6px;
        }

        .toolbar {
            align-items: center;
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .search {
            display: flex;
            gap: 8px;
            min-width: min(100%, 420px);
        }

        .field {
            display: grid;
            gap: 6px;
        }

        .field label {
            font-weight: 700;
        }

        .field input,
        .field select,
        .field textarea,
        .search input,
        .search select {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            min-height: 40px;
            padding: 9px 11px;
            width: 100%;
        }

        .field textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .span-2 {
            grid-column: 1 / -1;
        }

        .error-text {
            color: var(--danger);
            font-size: 0.9rem;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 16px;
            padding: 12px 14px;
        }

        .alert.success {
            background: #ecfdf3;
            border: 1px solid #abefc6;
            color: #067647;
        }

        .alert.error {
            background: #fff4f2;
            border: 1px solid #fecdca;
            color: var(--danger);
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border-bottom: 1px solid var(--border);
            padding: 12px 14px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fbfa;
            color: #475467;
            font-size: 0.82rem;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #fbfdfc;
        }

        .table-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .link {
            color: var(--accent-dark);
            font-weight: 700;
        }

        .badge {
            background: #eef8f6;
            border: 1px solid #b7deda;
            border-radius: 999px;
            color: var(--accent-dark);
            display: inline-flex;
            font-size: 0.85rem;
            font-weight: 800;
            padding: 3px 9px;
        }

        .badge.warn {
            background: #fffaeb;
            border-color: #fedf89;
            color: #93370d;
        }

        .badge.danger {
            background: #fff4f2;
            border-color: #fecdca;
            color: var(--danger);
        }

        .detail-list {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .detail-list div {
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
        }

        .detail-list dt {
            color: var(--muted);
            font-size: 0.88rem;
        }

        .detail-list dd {
            font-weight: 700;
            margin: 2px 0 0;
        }

        .pagination {
            padding: 14px 18px;
        }

        @media (max-width: 1080px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .two-col {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .app {
                grid-template-columns: 1fr;
            }

            .sidebar {
                padding: 18px;
            }

            .brand {
                margin-bottom: 14px;
            }

            .nav {
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }

            .nav a {
                text-align: center;
            }

            .content {
                padding: 18px;
            }

            .page-header,
            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .form-grid,
            .detail-list,
            .stats {
                grid-template-columns: 1fr;
            }

            table {
                min-width: 720px;
            }

            .panel {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">Library Manager</a>
        <nav class="nav" aria-label="Primary">
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
            <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Books</a>
            <a href="{{ route('members.index') }}" @class(['active' => request()->routeIs('members.*')])>Members</a>
            <a href="{{ route('loans.index') }}" @class(['active' => request()->routeIs('loans.*')])>Loans</a>
            <a href="{{ route('reservations.index') }}" @class(['active' => request()->routeIs('reservations.*')])>Reservations</a>
            <a href="{{ route('reports.inventory') }}" @class(['active' => request()->routeIs('reports.*')])>Reports</a>
        </nav>
    </aside>

    <main class="content">
        <header class="page-header">
            <div class="page-title">
                <h1>@yield('heading', 'Library Management')</h1>
                @hasSection('subheading')
                    <p>@yield('subheading')</p>
                @endif
            </div>
            <div class="actions">
                @yield('actions')
            </div>
        </header>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>Fix the highlighted fields.</strong>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
