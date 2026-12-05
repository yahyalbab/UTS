<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Biodata Mahasiswa')</title>
    <style>
        :root{
            --sidebar:#111827;
            --bg:#f4f6fb;
            --card:#fff;
            --text:#1f2937;
            --muted:#6b7280;
            --line:#e5e7eb;
            --primary:#4f46e5;
            --primary-dark:#4338ca;
        }
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--text);font:15px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}
        a{color:var(--primary);text-decoration:none}
        a:hover{text-decoration:underline}

        /* ---------- Layout ---------- */
        .layout{display:flex;min-height:100vh}
        .sidebar{
            width:240px;flex:0 0 240px;background:var(--sidebar);color:#cbd5e1;
            display:flex;flex-direction:column;position:sticky;top:0;height:100vh;padding:22px 16px;
        }
        .brand{display:flex;align-items:center;gap:10px;color:#fff}
        .brand-mark{
            width:38px;height:38px;flex:0 0 38px;display:grid;place-items:center;
            background:var(--primary);color:#fff;border-radius:10px;font-weight:700;font-size:1.1rem;
        }
        .brand strong{display:block;font-size:.98rem;line-height:1.2}
        .brand span{font-size:.75rem;color:#94a3b8}

        .nav{display:flex;flex-direction:column;gap:4px;margin-top:26px}
        .nav a{
            display:block;padding:10px 12px;border-radius:8px;color:#cbd5e1;
            font-size:.9rem;text-decoration:none;transition:background .15s,color .15s;
        }
        .nav a:hover{background:#1f2937;color:#fff}
        .nav a.active{background:var(--primary);color:#fff;font-weight:600}
        .nav .nav-label{
            margin:18px 12px 6px;font-size:.68rem;font-weight:700;letter-spacing:.08em;
            text-transform:uppercase;color:#64748b;
        }

        .sidebar-foot{margin-top:auto;padding-top:16px;border-top:1px solid #1f2937}
        .user{display:flex;align-items:center;gap:10px;margin-bottom:12px;min-width:0}
        .user-avatar{
            width:34px;height:34px;flex:0 0 34px;display:grid;place-items:center;border-radius:50%;
            background:#334155;color:#fff;font-weight:700;font-size:.85rem;text-transform:uppercase;
        }
        .user strong{display:block;font-size:.82rem;color:#f1f5f9;line-height:1.3}
        .user span{display:block;font-size:.7rem;color:#94a3b8;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .logout{margin:0}
        .logout button{
            width:100%;padding:9px 12px;border:1px solid #334155;border-radius:8px;background:transparent;
            color:#fca5a5;font:inherit;font-size:.85rem;cursor:pointer;
        }
        .logout button:hover{background:#7f1d1d;border-color:#7f1d1d;color:#fff}

        .main{flex:1;min-width:0;padding:28px 32px}
        .page-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;margin-bottom:20px;flex-wrap:wrap}
        .page-head h1{margin:0;font-size:1.35rem}
        .page-head p{margin:3px 0 0;color:var(--muted);font-size:.88rem}

        .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:24px;box-shadow:0 1px 2px rgba(16,24,40,.04)}

        /* ---------- Form ---------- */
        label{display:block;margin:14px 0 5px;font-size:.85rem;color:#374151;font-weight:500}
        input,select,textarea{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font:inherit;background:#fff;color:var(--text)}
        input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(79,70,229,.12)}
        textarea{resize:vertical;min-height:90px}
        input[type=radio]{width:auto;margin-right:4px}
        input[type=file]{padding:8px;background:#fafafa}
        small{color:#dc2626;font-size:.8rem}

        button{padding:10px 18px;border:0;border-radius:8px;background:var(--primary);color:#fff;font:inherit;cursor:pointer}
        button:hover{background:var(--primary-dark)}
        .btn{display:inline-block;padding:10px 18px;border-radius:8px;background:var(--primary);color:#fff;font-size:.9rem;text-decoration:none}
        .btn:hover{background:var(--primary-dark);text-decoration:none}
        .btn-ghost{display:inline-block;padding:10px 18px;border-radius:8px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:.9rem;text-decoration:none}
        .btn-ghost:hover{background:#f9fafb;text-decoration:none}
        .btn-danger{background:#fff;color:#dc2626;border:1px solid #fecaca}
        .btn-danger:hover{background:#dc2626;color:#fff}
        .btn-sm{padding:6px 12px;font-size:.8rem;border-radius:6px}
        .form-actions{display:flex;align-items:center;gap:12px;margin-top:24px}

        .success{margin:0 0 18px;padding:10px 14px;border:1px solid #bbf7d0;border-radius:8px;background:#f0fdf4;color:#15803d;font-size:.9rem}

        /* ---------- Tabel ---------- */
        .table-wrap{overflow-x:auto;background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 2px rgba(16,24,40,.04)}
        table{width:100%;border-collapse:collapse;min-width:900px}
        thead th{
            padding:12px 14px;text-align:left;font-size:.72rem;font-weight:700;letter-spacing:.05em;
            text-transform:uppercase;color:#6b7280;background:#f8fafc;border-bottom:1px solid var(--line);white-space:nowrap;
        }
        tbody td{padding:12px 14px;border-bottom:1px solid #f1f5f9;font-size:.88rem;vertical-align:middle}
        tbody tr:last-child td{border-bottom:0}
        tbody tr:hover{background:#f9fafb}
        .thumb{width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid var(--line);display:block}
        .thumb-empty{width:44px;height:44px;border-radius:10px;background:#f3f4f6;display:grid;place-items:center;color:#9ca3af;font-size:.65rem}
        .nim{font-weight:600;white-space:nowrap}
        .badge{display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:600;white-space:nowrap}
        .badge-l{background:#e0e7ff;color:#3730a3}
        .badge-p{background:#fce7f3;color:#9d174d}
        .actions{display:flex;align-items:center;gap:8px}
        .actions form{margin:0}
        .empty{padding:40px 16px;text-align:center;color:var(--muted)}

        /* ---------- Halaman login ---------- */
        .auth-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .auth-card{width:100%;max-width:400px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:28px;box-shadow:0 10px 30px rgba(16,24,40,.08)}
        .auth-card h2{margin:0 0 4px;font-size:1.3rem}
        .auth-card .auth-sub{margin:0 0 8px;color:var(--muted);font-size:.88rem}

        /* ---------- Responsif ---------- */
        @media (max-width:820px){
            .layout{flex-direction:column}
            .sidebar{width:100%;flex:none;height:auto;position:static;flex-direction:row;align-items:center;gap:14px;padding:12px 16px}
            .brand{margin-right:8px}
            .brand span{display:none}
            .nav{flex-direction:row;margin:0;gap:2px;overflow-x:auto}
            .nav a{white-space:nowrap;padding:8px 10px}
            .nav .nav-label{display:none}
            .sidebar-foot{margin:0 0 0 auto;border:0;padding:0;display:flex;align-items:center;gap:10px}
            .user{margin:0}
            .user div{display:none}
            .logout button{white-space:nowrap;padding:8px 12px}
            .main{padding:20px 16px}
        }
    </style>
</head>
<body>
    @auth
        <div class="layout">
            <aside class="sidebar">
                <div class="brand">
                    <span class="brand-mark">B</span>
                    <div>
                        <strong>Biodata</strong>
                        <span>Mahasiswa</span>
                    </div>
                </div>

                <nav class="nav">
                    <span class="nav-label">Menu</span>
                    <a href="/biodata" class="{{ request()->routeIs('biodata.index') ? 'active' : '' }}">Daftar Biodata</a>
                    <a href="/biodata/create" class="{{ request()->routeIs('biodata.create') ? 'active' : '' }}">Tambah Data</a>
                </nav>

                <div class="sidebar-foot">
                    <div class="user">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                        <div>
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                    <form method="POST" action="/logout" class="logout">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </aside>

            <main class="main">
                <div class="page-head">
                    <div>
                        <h1>@yield('title', 'Biodata Mahasiswa')</h1>
                        <p>@yield('subtitle', 'Kelola data biodata mahasiswa.')</p>
                    </div>
                    @hasSection('actions')
                        <div>@yield('actions')</div>
                    @endif
                </div>

                @if (session('success'))
                    <p class="success">{{ session('success') }}</p>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        <div class="auth-wrap">
            <div class="auth-card">
                @yield('content')
            </div>
        </div>
    @endauth
</body>
</html>
