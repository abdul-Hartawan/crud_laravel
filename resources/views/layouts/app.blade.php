
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Data Mahasiswa') -
        {{ config('app.name', 'Sistem Akademik') }}
    </title>

    <style>
        :root {
            --cream: #faf6f0;
            --paper: #fffdf9;
            --pink: #b97878;
            --pink-soft: #efd5d2;
            --pink-light: #f7e8e5;
            --brown: #5d4b45;
            --text: #4f4541;
            --muted: #9b8e88;
            --line: #eee3dc;
            --sage: #dfe8dc;
            --sage-text: #71806b;
            --danger: #b96f6f;
            --danger-soft: #f8e4e2;
            --shadow: 0 18px 45px rgba(93, 75, 69, .08);
            --radius: 20px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            font-family:
                Inter, ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;

            background:
                radial-gradient(
                    circle at top right,
                    rgba(239, 213, 210, .55),
                    transparent 30%
                ),
                radial-gradient(
                    circle at bottom left,
                    rgba(223, 232, 220, .45),
                    transparent 28%
                ),
                var(--cream);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;

            background: rgba(255, 253, 249, .88);
            border-bottom: 1px solid rgba(238, 227, 220, .9);

            backdrop-filter: blur(16px);
        }

        .topbar-inner {
            width: min(1180px, calc(100% - 40px));
            min-height: 76px;
            margin: 0 auto;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;

            display: grid;
            place-items: center;

            color: white;
            background:
                linear-gradient(
                    135deg,
                    var(--pink),
                    #c99595
                );

            border-radius: 14px;

            box-shadow:
                0 9px 20px rgba(185, 120, 120, .22);
        }

        .brand-logo svg {
            width: 22px;
            height: 22px;
        }

        .brand-title {
            margin: 0;

            color: var(--brown);
            font-size: 16px;
            font-weight: 850;
            letter-spacing: -.3px;
        }

        .brand-subtitle {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 10px 15px;

            color: var(--pink);
            background: var(--pink-light);

            border: 1px solid rgba(185, 120, 120, .08);
            border-radius: 12px;

            font-size: 13px;
            font-weight: 800;

            transition: .2s ease;
        }

        .nav-link:hover {
            color: white;
            background: var(--pink);
            transform: translateY(-1px);
        }

        /* =========================
           MAIN
        ========================= */

        .main-content {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            padding: 42px 0 64px;
        }

        /* =========================
           PAGE HEADING
        ========================= */

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;

            gap: 24px;
            margin-bottom: 28px;
        }

        .eyebrow {
            margin: 0 0 9px;

            color: var(--pink);
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .page-title {
            margin: 0;

            color: var(--brown);
            font-size: clamp(28px, 4vw, 40px);
            line-height: 1.1;
            letter-spacing: -1.3px;
        }

        .page-description {
            max-width: 650px;
            margin: 10px 0 0;

            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            background: rgba(255, 253, 249, .94);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        /* =========================
           STATS
        ========================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);

            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;

            padding: 22px;
        }

        .stat-card::after {
            position: absolute;
            right: -20px;
            bottom: -28px;

            width: 90px;
            height: 90px;

            border-radius: 50%;
            background: var(--pink-light);

            content: "";
        }

        .stat-card:nth-child(2)::after {
            background: #f1ebe2;
        }

        .stat-card:nth-child(3)::after {
            background: var(--sage);
        }

        .stat-label {
            position: relative;
            z-index: 1;

            margin: 0 0 9px;

            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
        }

        .stat-value {
            position: relative;
            z-index: 1;

            margin: 0;

            color: var(--brown);
            font-size: 30px;
            font-weight: 850;
            letter-spacing: -1px;
        }

        /* =========================
           TOOLBAR
        ========================= */

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 16px;
            padding: 20px;

            border-bottom: 1px solid var(--line);
        }

        .search-form {
            display: flex;
            flex: 1;
            gap: 10px;
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            max-width: 500px;
        }

        .search-icon {
            position: absolute;
            top: 50%;
            left: 14px;

            width: 17px;
            height: 17px;

            color: #b5a6a0;

            transform: translateY(-50%);
        }

        .form-control {
            width: 100%;

            padding: 12px 14px;

            color: var(--text);
            background: #fffdfa;

            border: 1px solid var(--line);
            border-radius: 12px;

            outline: none;

            transition: .2s ease;
        }

        .form-control::placeholder {
            color: #b8aaa4;
        }

        .search-wrapper .form-control {
            padding-left: 43px;
        }

        .form-control:focus {
            border-color: var(--pink);

            box-shadow:
                0 0 0 4px rgba(185, 120, 120, .10);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* =========================
           BUTTON
        ========================= */

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 8px;
            min-height: 43px;
            padding: 0 17px;

            border: 0;
            border-radius: 12px;

            cursor: pointer;

            font-size: 13px;
            font-weight: 850;

            transition: .2s ease;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button-primary {
            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--pink),
                    #c78d8d
                );

            box-shadow:
                0 9px 20px rgba(185, 120, 120, .20);
        }

        .button-primary:hover {
            box-shadow:
                0 12px 24px rgba(185, 120, 120, .26);
        }

        .button-secondary {
            color: var(--brown);
            background: #f3ece6;
        }

        .button-secondary:hover {
            background: #eadfd7;
        }

        .button-danger {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .button-danger:hover {
            background: #f3d8d5;
        }

        .button svg {
            width: 17px;
            height: 17px;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            min-width: 800px;

            border-collapse: collapse;
        }

        .data-table th {
            padding: 15px 20px;

            color: #a08f88;
            background: #fcf8f4;

            border-bottom: 1px solid var(--line);

            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;

            text-align: left;
            text-transform: uppercase;
        }

        .data-table td {
            padding: 17px 20px;

            color: var(--text);

            border-bottom: 1px solid #f2eae5;

            font-size: 14px;
            vertical-align: middle;
        }

        .data-table tbody tr {
            transition: .2s ease;
        }

        .data-table tbody tr:hover {
            background: #fffaf7;
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 39px;
            height: 39px;

            display: grid;
            flex-shrink: 0;
            place-items: center;

            color: var(--pink);
            background: var(--pink-light);

            border-radius: 13px;

            font-size: 12px;
            font-weight: 900;
        }

        .student-name {
            margin: 0 0 3px;

            color: var(--brown);
            font-weight: 850;
        }

        .student-email {
            margin: 0;

            color: var(--muted);
            font-size: 12px;
        }

        .nim-badge,
        .gender-badge {
            display: inline-flex;
            align-items: center;

            padding: 6px 10px;

            border-radius: 9px;

            font-size: 11px;
            font-weight: 850;
        }

        .nim-badge {
            color: var(--pink);
            background: var(--pink-light);
        }

        .gender-badge {
            color: var(--sage-text);
            background: var(--sage);
        }

        .action-group {
            display: flex;
            gap: 8px;
        }

        .icon-button {
            width: 35px;
            height: 35px;

            display: inline-grid;
            place-items: center;

            border: 0;
            border-radius: 10px;

            cursor: pointer;

            transition: .2s ease;
        }

        .icon-button:hover {
            transform: translateY(-1px);
        }

        .icon-button svg {
            width: 16px;
            height: 16px;
        }

        .icon-edit {
            color: var(--pink);
            background: var(--pink-light);
        }

        .icon-delete {
            color: var(--danger);
            background: var(--danger-soft);
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty-state {
            padding: 64px 24px;

            color: var(--muted);
            text-align: center;
        }

        .empty-state svg {
            width: 48px;
            height: 48px;
            margin-bottom: 12px;

            color: #d7b5b3;
        }

        .empty-state h3 {
            margin: 0 0 7px;

            color: var(--brown);
            font-size: 18px;
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
        }

        /* =========================
           PAGINATION
        ========================= */

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 16px;
            padding: 18px 20px;
        }

        .pagination-info {
            color: var(--muted);
            font-size: 12px;
        }

        .pagination {
            display: flex;
            gap: 7px;
        }

        .page-link {
            min-width: 36px;
            height: 36px;

            display: inline-grid;
            place-items: center;

            padding: 0 10px;

            color: var(--brown);
            background: #fffdfa;

            border: 1px solid var(--line);
            border-radius: 10px;

            font-size: 12px;
            font-weight: 800;
        }

        .page-link:hover {
            color: var(--pink);
            border-color: var(--pink);
        }

        .page-link.disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        .page-link.active {
            color: white;
            background: var(--pink);
            border-color: var(--pink);
        }

        /* =========================
           FORM
        ========================= */

        .form-card {
            max-width: 860px;
            margin: 0 auto;
            padding: 28px;
        }

        .form-header {
            padding-bottom: 22px;
            margin-bottom: 24px;

            border-bottom: 1px solid var(--line);
        }

        .form-header h2 {
            margin: 0 0 8px;

            color: var(--brown);
            font-size: 22px;
            letter-spacing: -.5px;
        }

        .form-header p {
            margin: 0;

            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            color: var(--brown);
            font-size: 13px;
            font-weight: 850;
        }

        .required {
            color: var(--pink);
        }

        .form-help {
            color: var(--muted);
            font-size: 11px;
        }

        .error-message {
            color: var(--danger);
            font-size: 12px;
            font-weight: 650;
        }

        .input-error {
            border-color: var(--danger) !important;

            box-shadow:
                0 0 0 4px rgba(185, 111, 111, .08);
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            display: flex;
            align-items: flex-start;

            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 22px;

            border-radius: 13px;

            font-size: 13px;
            line-height: 1.5;
        }

        .alert-success {
            color: #71806b;
            background: var(--sage);
            border: 1px solid #d2dfce;
        }

        .alert-error {
            color: #a65f5f;
            background: var(--danger-soft);
            border: 1px solid #efd0cd;
        }

        .alert svg {
            width: 18px;
            height: 18px;

            flex-shrink: 0;
            margin-top: 1px;
        }

        .error-list {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        /* =========================
           FORM ACTIONS
        ========================= */

        .form-actions {
            display: flex;
            justify-content: flex-end;

            gap: 10px;
            padding-top: 25px;
            margin-top: 26px;

            border-top: 1px dashed var(--line);
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            width: min(1180px, calc(100% - 40px));

            padding: 0 0 30px;
            margin: 0 auto;

            color: var(--muted);

            font-size: 11px;
            text-align: center;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 760px) {
            .topbar-inner,
            .main-content,
            .footer {
                width: min(100% - 28px, 1180px);
            }

            .topbar-inner {
                min-height: 68px;
            }

            .brand-subtitle {
                display: none;
            }

            .main-content {
                padding-top: 28px;
            }

            .page-heading {
                display: block;
            }

            .page-heading .button {
                width: 100%;
                margin-top: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-form {
                flex-direction: column;
            }

            .search-wrapper {
                max-width: none;
            }

            .search-form .button {
                width: 100%;
            }

            .pagination-wrapper {
                align-items: stretch;
                flex-direction: column;
            }

            .pagination {
                justify-content: center;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .button {
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="app-shell">

        <header class="topbar">
            <div class="topbar-inner">

                <a href="{{ route('mahasiswa.index') }}" class="brand">

                    <span class="brand-logo">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M3 10.5 12 5l9 5.5-9 5-9-5Z"></path>
                            <path d="M6 12.5V17c3.5 2.5 6.5 2.5 12 0v-4.5"></path>
                            <path d="M21 10.5V16"></path>

                        </svg>
                    </span>

                    <span>
                        <p class="brand-title">
                            {{ config('app.name', 'Sistem Akademik') }}
                        </p>

                        <p class="brand-subtitle">
                            Manajemen Data Mahasiswa
                        </p>
                    </span>

                </a>

                <a href="{{ route('mahasiswa.index') }}"
                   class="nav-link">

                    <svg width="17"
                         height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 10h18"></path>
                        <path d="M5 10v10h14V10"></path>
                        <path d="M4 10 12 3l8 7"></path>

                    </svg>

                    Data Mahasiswa
                </a>

            </div>
        </header>

        <main class="main-content">

            @if (session('success'))
                <div class="alert alert-success">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m9 12 2 2 4-4"></path>
                        <circle cx="12" cy="12" r="9"></circle>

                    </svg>

                    <span>{{ session('success') }}</span>

                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>

                    </svg>

                    <div>

                        <strong>
                            Periksa kembali data yang dimasukkan.
                        </strong>

                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                </div>
            @endif

            @yield('content')

        </main>

        <footer class="footer">
            &copy; {{ date('Y') }}
            {{ config('app.name', 'Sistem Akademik') }}.
            Data Mahasiswa Kelompok 4♡
        </footer>

    </div>
</body>
</html>
```