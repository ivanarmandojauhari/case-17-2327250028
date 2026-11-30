<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ServiceAC')</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,700;1,500;1,700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg:          #1e3932;
            --bg-deep:     #16302a;
            --surface:     #244c42;
            --surface-2:   #2d5a4e;
            --border:      #35594f;
            --cream:       #ead9b5;
            --cream-soft:  #f5efe0;
            --gold:        #d4af6a;
            --text:        #f0e8d8;
            --text-muted:  #a8b8ae;
            --danger:      #e07a5f;
            --success:     #a4c49a;
            --warning:     #d4af6a;
            --info:        #8cb4c4;
        }

        * { -webkit-font-smoothing: antialiased; }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6, .display-1, .display-2, .display-3, .display-4, .display-5, .display-6 {
            font-family: 'Playfair Display', Georgia, serif;
            color: var(--cream-soft);
            letter-spacing: -0.01em;
        }

        .display-serif-italic { font-family: 'Playfair Display', Georgia, serif; font-style: italic; color: var(--cream); }

        .brand-mark {
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--cream-soft);
        }

        /* Navbar */
        .navbar {
            background-color: var(--bg-deep) !important;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(234, 217, 181, 0.08);
        }
        .navbar .navbar-brand { color: var(--cream-soft) !important; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; font-size: 1.1rem; }
        .navbar .navbar-brand small { display: block; font-size: 0.65rem; letter-spacing: 0.2em; color: var(--text-muted); font-weight: 400; }
        .navbar .nav-link { color: var(--text) !important; font-weight: 500; }
        .navbar .nav-link:hover { color: var(--cream) !important; }
        .navbar .btn-light { background-color: var(--cream); color: var(--bg-deep); border: none; font-weight: 600; border-radius: 999px; padding: 0.4rem 1.2rem; }
        .navbar .btn-light:hover { background-color: var(--cream-soft); }
        .navbar .dropdown-menu { background-color: var(--surface); border: 1px solid var(--border); }
        .navbar .dropdown-item { color: var(--text); }
        .navbar .dropdown-item:hover { background-color: var(--surface-2); color: var(--cream); }
        .navbar .dropdown-divider { border-top-color: var(--border); }
        .navbar-toggler { border-color: var(--border); }
        .navbar-toggler-icon { filter: invert(1) brightness(1.2); }
        .badge-chip { background: rgba(234, 217, 181, 0.15); color: var(--cream); font-weight: 500; padding: 0.3rem 0.65rem; border-radius: 999px; font-size: 0.7rem; letter-spacing: 0.08em; }

        /* Sidebar */
        .sidebar {
            min-height: calc(100vh - 85px);
            background: var(--bg-deep);
            border-right: 1px solid var(--border);
            padding-top: 1.5rem;
        }
        .sidebar .nav-link {
            color: var(--text);
            padding: 0.7rem 1rem;
            border-radius: 12px;
            margin-bottom: 0.25rem;
            font-weight: 500;
            transition: all .15s;
        }
        .sidebar .nav-link.active {
            background: var(--cream);
            color: var(--bg-deep);
        }
        .sidebar .nav-link:hover:not(.active) {
            background: var(--surface);
            color: var(--cream);
        }

        /* Cards */
        .card, .card-stats {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }
        .card-header, .card-footer { background-color: transparent; border-color: var(--border); color: var(--cream); }
        .card h1, .card h2, .card h3, .card h4, .card h5, .card h6 { color: var(--cream-soft); }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, var(--bg-deep) 0%, var(--bg) 60%, var(--surface) 100%);
            color: var(--cream-soft);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 85% 20%, rgba(212, 175, 106, 0.18), transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(234, 217, 181, 0.12), transparent 50%);
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: rgba(212, 175, 106, 0.18);
            border: 1px solid rgba(212, 175, 106, 0.4);
            color: var(--gold);
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        .hero-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 500;
            font-size: clamp(2.5rem, 6vw, 5rem);
            line-height: 1;
            color: var(--cream-soft);
            margin: 0;
        }
        .hero-title em {
            font-style: italic;
            color: var(--cream);
            font-weight: 500;
        }
        .hero-decoration {
            position: absolute;
            font-size: 18rem;
            color: rgba(234, 217, 181, 0.05);
            right: -3rem;
            top: -2rem;
            line-height: 1;
            pointer-events: none;
        }

        /* Buttons */
        .btn { border-radius: 999px; font-weight: 500; padding: 0.55rem 1.3rem; }
        .btn-primary {
            background-color: var(--cream);
            border-color: var(--cream);
            color: var(--bg-deep);
            font-weight: 600;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--cream-soft);
            border-color: var(--cream-soft);
            color: var(--bg-deep);
        }
        .btn-outline-primary {
            color: var(--cream);
            border-color: var(--cream);
            background: transparent;
        }
        .btn-outline-primary:hover { background-color: var(--cream); color: var(--bg-deep); border-color: var(--cream); }
        .btn-outline-secondary {
            color: var(--text);
            border-color: var(--border);
        }
        .btn-outline-secondary:hover { background: var(--surface-2); color: var(--cream); border-color: var(--surface-2); }
        .btn-light {
            background-color: var(--cream);
            color: var(--bg-deep);
            border: none;
        }
        .btn-outline-light {
            border-color: var(--cream);
            color: var(--cream);
        }
        .btn-outline-light:hover { background: var(--cream); color: var(--bg-deep); }
        .btn-success { background-color: var(--success); border-color: var(--success); color: var(--bg-deep); font-weight: 600; }
        .btn-danger  { background-color: var(--danger);  border-color: var(--danger);  color: var(--cream-soft); font-weight: 600; }
        .btn-warning { background-color: var(--gold);    border-color: var(--gold);    color: var(--bg-deep); font-weight: 600; }

        /* Forms */
        .form-control, .form-select {
            background-color: var(--bg-deep);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 12px;
            padding: 0.6rem 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            background-color: var(--bg-deep);
            border-color: var(--cream);
            color: var(--cream-soft);
            box-shadow: 0 0 0 0.2rem rgba(234, 217, 181, 0.2);
        }
        .form-control::placeholder { color: rgba(240, 232, 216, 0.4); }
        .form-label { color: var(--cream-soft); font-weight: 500; font-size: 0.9rem; }
        .form-text { color: var(--text-muted); font-size: 0.8rem; }
        .form-check-input { background-color: var(--bg-deep); border-color: var(--border); }
        .form-check-input:checked { background-color: var(--cream); border-color: var(--cream); }
        .form-check-label { color: var(--text); }

        /* Tables */
        .table {
            --bs-table-bg: var(--surface);
            --bs-table-color: var(--text);
            --bs-table-border-color: var(--border);
            --bs-table-striped-bg: var(--surface-2);
            --bs-table-striped-color: var(--text);
            --bs-table-hover-bg: var(--surface-2);
            --bs-table-hover-color: var(--cream-soft);
            color: var(--text);
        }
        .table thead { background-color: var(--bg-deep); color: var(--cream); }
        .table thead th { border-bottom: 1px solid var(--border); color: var(--cream); font-weight: 600; font-size: 0.8rem; letter-spacing: 0.06em; text-transform: uppercase; padding: 1rem; }
        .table-light { --bs-table-bg: var(--bg-deep); --bs-table-color: var(--cream); }
        .table td { border-color: var(--border); padding: 0.9rem 1rem; vertical-align: middle; }
        .table a { color: var(--cream); text-decoration: none; }
        .table a:hover { color: var(--cream-soft); text-decoration: underline; }

        /* Alerts */
        .alert { border-radius: 14px; border: 1px solid transparent; }
        .alert-success { background-color: rgba(164, 196, 154, 0.15); color: #c9dfc0; border-color: rgba(164, 196, 154, 0.35); }
        .alert-danger  { background-color: rgba(224, 122, 95, 0.15); color: #f0b3a3; border-color: rgba(224, 122, 95, 0.35); }
        .alert-warning { background-color: rgba(212, 175, 106, 0.15); color: #e6c892; border-color: rgba(212, 175, 106, 0.35); }
        .alert-info    { background-color: rgba(140, 180, 196, 0.15); color: #b3d1dd; border-color: rgba(140, 180, 196, 0.35); }

        /* Badges */
        .badge { font-weight: 500; border-radius: 999px; padding: 0.4em 0.85em; }

        /* Links / pagination */
        a { color: var(--cream); }
        a:hover { color: var(--cream-soft); }
        .text-muted { color: var(--text-muted) !important; }
        .text-dark  { color: var(--text) !important; }
        .text-primary { color: var(--cream) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger  { color: var(--danger) !important; }
        .text-warning { color: var(--gold) !important; }
        .border-top { border-color: var(--border) !important; }
        hr { border-color: var(--border); opacity: 0.6; }
        code { color: var(--gold); background: rgba(212, 175, 106, 0.1); padding: 0.15rem 0.4rem; border-radius: 6px; }

        /* Pagination */
        .page-link { background-color: var(--surface); border-color: var(--border); color: var(--text); }
        .page-link:hover { background-color: var(--surface-2); color: var(--cream); border-color: var(--border); }
        .page-item.active .page-link { background-color: var(--cream); border-color: var(--cream); color: var(--bg-deep); }
        .page-item.disabled .page-link { background-color: var(--bg-deep); color: var(--text-muted); border-color: var(--border); }

        /* Footer */
        .footer {
            background-color: var(--bg-deep);
            color: var(--text-muted);
            font-size: 0.85rem;
            border-top: 1px solid var(--border);
        }

        /* Decorative circular media frame (burger-club style) */
        .media-frame {
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, var(--surface-2), var(--bg-deep) 70%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: inset 0 0 40px rgba(0,0,0,0.5), 0 20px 50px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
            max-width: 420px;
            margin: 0 auto;
        }
        .media-frame i { font-size: 11rem; color: var(--cream); filter: drop-shadow(0 8px 20px rgba(0,0,0,0.3)); }

        /* Thumbnail chips (small circles like reference's menu dots) */
        .thumb-chip {
            width: 70px; height: 70px;
            border-radius: 16px;
            background: var(--surface-2);
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid var(--border);
            color: var(--cream);
            font-size: 1.6rem;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--surface-2); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--border); }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <div class="container-fluid">
        <div class="row">
            @hasSection('sidebar')
                <aside class="col-md-3 col-lg-2 sidebar py-3">
                    @yield('sidebar')
                </aside>
                <main class="col-md-9 col-lg-10 py-4 px-4">
                    @include('partials.alerts')
                    @yield('content')
                </main>
            @else
                <main class="col-12 py-4">
                    <div class="container">
                        @include('partials.alerts')
                        @yield('content')
                    </div>
                </main>
            @endif
        </div>
    </div>

    <footer class="footer text-center py-3">
        &copy; {{ date('Y') }} ServiceAC &middot; Aplikasi Uji Kompetensi Web Developer LSP UMDP
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
                bootstrap.Alert.getOrCreateInstance(el).close();
            });
        }, 6000);

        // Rupiah input mask: format "300000" -> "300.000", accept "300rb" / "1.5jt" shorthand
        (function () {
            const formatIDR = (n) => String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            const parseShortcut = (raw) => {
                let s = String(raw).trim().toLowerCase().replace(/\s+/g, '');
                let mult = 1;
                if (/(rb|ribu|k)$/.test(s))        { mult = 1_000;       s = s.replace(/(rb|ribu|k)$/, ''); }
                else if (/(jt|juta|m)$/.test(s))   { mult = 1_000_000;   s = s.replace(/(jt|juta|m)$/, ''); }
                else if (/(mlr|milyar|b)$/.test(s)){ mult = 1_000_000_000; s = s.replace(/(mlr|milyar|b)$/, ''); }
                s = s.replace(/\./g, '').replace(',', '.');
                const n = parseFloat(s);
                return isNaN(n) ? '' : Math.round(n * mult);
            };

            const apply = (input) => {
                if (input.dataset.moneyBound) return;
                input.dataset.moneyBound = '1';

                if (input.value) {
                    const digits = String(input.value).replace(/\D/g, '');
                    if (digits) input.value = formatIDR(digits);
                }

                input.addEventListener('input', () => {
                    const digits = input.value.replace(/\D/g, '');
                    input.value = digits ? formatIDR(digits) : '';
                });

                input.addEventListener('blur', () => {
                    if (/[a-z]/i.test(input.value)) {
                        const n = parseShortcut(input.value);
                        input.value = n === '' ? '' : formatIDR(n);
                    }
                });

                const form = input.closest('form');
                if (form && !form.dataset.moneyFormBound) {
                    form.dataset.moneyFormBound = '1';
                    form.addEventListener('submit', () => {
                        form.querySelectorAll('.money-input').forEach(i => {
                            if (/[a-z]/i.test(i.value)) {
                                const n = parseShortcut(i.value);
                                i.value = n === '' ? '' : String(n);
                            } else {
                                i.value = i.value.replace(/\./g, '');
                            }
                        });
                    });
                }
            };

            document.querySelectorAll('.money-input').forEach(apply);
        })();
    </script>
    @stack('scripts')
</body>
</html>
