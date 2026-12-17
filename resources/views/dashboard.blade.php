<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Kost Athia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            color-scheme: light;
            --olive: #3b4229;
            --olive-dark: #282d1b;
            --olive-soft: #eef0e8;
            --ink: #1c1c1a;
            --muted: #6e6c64;
            --line: #e5e2da;
            --surface: #fdfcf9;
            --background: #f5f3ee;
            --green: #2c5e3b;
            --green-light: #e8f3ec;
            --amber: #8a5a14;
            --amber-light: #f6ede0;
            --red: #992b2b;
            --red-light: #fae8e8;
            --info-bg: #eef3fa;
            --info-border: #c8d8f0;
            --info-text: #274c77;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--ink);
            font-family: 'Inter', Arial, sans-serif;
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible {
            outline: 2.5px solid var(--olive);
            outline-offset: 2px;
        }

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 5;
            display: flex;
            width: 252px;
            flex-direction: column;
            border-right: 1px solid var(--line);
            background: var(--surface);
            padding: 26px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 8px 34px;
            color: var(--ink);
            font-size: 18px;
            font-weight: 700;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--background);
            color: var(--muted);
            font-size: 15px;
            font-weight: 600;
        }

        .nav-label {
            margin: 0 10px 12px;
            color: #8c897f;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .nav-links {
            display: grid;
            gap: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            min-height: 41px;
            gap: 12px;
            border-radius: 8px;
            padding: 0 12px;
            color: #4a4842;
            font-weight: 500;
            transition: background .16s ease, color .16s ease;
        }

        .nav-link:hover {
            background: var(--background);
            color: var(--ink);
        }

        .nav-link.active {
            background: var(--olive-soft);
            color: var(--ink);
            font-weight: 600;
        }

        .mobile-logout {
            display: none;
        }

        .mobile-logout button {
            border: 0;
            background: transparent;
            cursor: pointer;
            font: inherit;
            text-align: left;
        }

        .nav-icon {
            display: inline-grid;
            width: 20px;
            place-items: center;
            color: var(--muted);
            font-size: 14px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .account-mini {
            overflow: hidden;
            margin: 0 4px 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            padding: 12px;
        }

        .account-mini strong,
        .account-mini span {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .account-mini strong {
            font-size: 13px;
            font-weight: 600;
        }

        .account-mini span {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .logout-form {
            margin: 0 4px;
        }

        .logout-button {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: #4a4842;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            padding: 10px 12px;
            text-align: left;
            transition: background .16s ease, border-color .16s ease, color .16s ease;
        }

        .logout-button:hover {
            border-color: #e6b8b8;
            background: var(--red-light);
            color: var(--red);
        }

        .main-content {
            min-width: 0;
            margin-left: 252px;
            padding: 34px 42px 52px;
        }

        .content-wrap {
            width: min(1240px, 100%);
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 26px;
        }

        .header-badges {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(26px, 3vw, 33px);
            font-weight: 700;
            letter-spacing: -.025em;
            color: var(--ink);
        }

        .page-subtitle {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .role-pill {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: #ffffff;
            color: var(--ink);
            font-size: 12px;
            font-weight: 500;
            padding: 7px 13px;
        }

        .alert {
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 13px 16px;
            line-height: 1.55;
        }

        .alert.success {
            border-color: #b7dcc4;
            background: var(--green-light);
            color: var(--green);
        }

        .alert.error {
            border-color: #e6b8b8;
            background: var(--red-light);
            color: var(--red);
        }

        .alert.info {
            border-color: var(--info-border);
            background: var(--info-bg);
            color: var(--info-text);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card,
        .panel,
        .info-card {
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--surface);
            box-shadow: 0 1px 3px rgba(28, 28, 26, .03);
        }

        .stat-card {
            padding: 18px 20px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .stat-label {
            color: #4a4842;
            font-size: 12px;
            font-weight: 500;
        }

        .stat-icon {
            display: grid;
            width: 30px;
            height: 30px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--background);
            color: var(--muted);
            font-size: 14px;
        }

        .stat-value {
            margin-top: 14px;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -.03em;
            color: var(--ink);
        }

        .stat-description {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .section {
            scroll-margin-top: 24px;
            margin-top: 28px;
        }

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -.015em;
            color: var(--ink);
        }

        .section-heading p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .panel {
            overflow: hidden;
        }

        .panel-body {
            padding: 18px 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            border-bottom: 1px solid var(--line);
            background: #f7f5f0;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .06em;
            padding: 12px 16px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            border-bottom: 1px solid #efece6;
            color: #363530;
            font-size: 12px;
            padding: 14px 16px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        td strong {
            color: var(--ink);
            font-size: 12px;
            font-weight: 600;
        }

        .muted {
            color: var(--muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            padding: 5px 10px;
            white-space: nowrap;
        }

        .badge.waiting {
            background: var(--amber-light);
            color: var(--amber);
        }

        .badge.approved,
        .badge.available {
            background: var(--green-light);
            color: var(--green);
        }

        .badge.rejected,
        .badge.occupied {
            background: var(--red-light);
            color: var(--red);
        }

        .badge.neutral {
            border: 1px solid var(--line);
            background: var(--background);
            color: #4a4842;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            border: 1px solid var(--olive);
            border-radius: 7px;
            background: var(--olive);
            color: #ffffff;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 14px;
            transition: background .16s ease, border-color .16s ease;
        }

        .button:hover {
            background: var(--olive-dark);
            border-color: var(--olive-dark);
        }

        .button.secondary {
            border-color: var(--line);
            background: #ffffff;
            color: var(--ink);
            font-weight: 500;
        }

        .button.secondary:hover {
            border-color: #cfc9bc;
            background: var(--background);
        }

        .button.danger {
            border-color: #8f2d2d;
            background: #8f2d2d;
            color: #ffffff;
        }

        .button.danger:hover {
            border-color: #732222;
            background: #732222;
        }

        .button.small {
            min-height: 31px;
            padding: 6px 11px;
            font-size: 11px;
        }

        .empty-state {
            padding: 30px 20px;
            color: var(--muted);
            text-align: center;
            line-height: 1.65;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 5px;
            color: var(--ink);
        }

        .info-card {
            padding: 18px 20px;
        }

        .info-card h3 {
            margin: 0 0 12px;
            font-size: 14px;
        }

        .detail-list {
            display: grid;
            gap: 10px;
            margin: 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            line-height: 1.5;
        }

        .detail-row dt {
            color: var(--muted);
        }

        .detail-row dd {
            margin: 0;
            color: var(--ink);
            font-weight: 600;
            text-align: right;
        }

        .notice {
            border: 1px solid var(--info-border);
            border-radius: 7px;
            background: var(--info-bg);
            color: var(--info-text);
            font-size: 12px;
            line-height: 1.6;
            margin-top: 14px;
            padding: 11px 15px;
        }

        .notice.warning {
            border-color: #e8cfa4;
            background: var(--amber-light);
            color: var(--amber);
        }

        @media (max-width: 1100px) {
            .main-content {
                padding-right: 26px;
                padding-left: 26px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                position: sticky;
                inset: 0 0 auto;
                width: 100%;
                height: auto;
                border-right: 0;
                border-bottom: 1px solid var(--line);
                padding: 12px 16px 10px;
            }

            .brand {
                margin: 0 0 10px;
                font-size: 17px;
            }

            .brand-mark {
                width: 30px;
                height: 30px;
            }

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .nav-links {
                display: flex;
                overflow-x: auto;
                gap: 5px;
                padding-bottom: 2px;
            }

            .mobile-logout {
                display: block;
                flex: 0 0 auto;
                margin: 0;
            }

            .nav-link {
                min-height: 36px;
                flex: 0 0 auto;
                gap: 7px;
                padding: 0 10px;
                font-size: 11px;
            }

            .main-content {
                margin-left: 0;
                padding: 26px 18px 40px;
            }

            .page-header {
                margin-bottom: 21px;
            }

            .section {
                scroll-margin-top: 120px;
            }
        }

        @media (max-width: 520px) {
            .main-content {
                padding-right: 14px;
                padding-left: 14px;
            }

            .page-header {
                flex-direction: column;
                gap: 12px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-value {
                font-size: 25px;
            }

            .panel-body {
                padding: 15px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/athia-theme.css') }}">
</head>

<body>

    @php
        $currentUser = Auth::user();
        $isAdmin = $currentUser->role === 'admin';

        $residentStatusLabels = [
            'pending' => 'Menunggu persetujuan',
            'submitted' => 'Menunggu persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Menunggu persetujuan',
        ];

        $roomStatusLabels = [
            'tersedia' => 'Tersedia',
            'terisi' => 'Terisi',
            'sedang_dipesan' => 'Sedang dipesan',
            'belum_dikonfirmasi' => 'Belum dikonfirmasi',
        ];
    @endphp

    <div class="app-shell">

        <aside class="sidebar" aria-label="Navigasi dashboard">

            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span>Kost Athia</span>
            </a>

            <p class="nav-label">
                Menu {{ $isAdmin ? 'Admin' : 'Penghuni' }}
            </p>

            <nav class="nav-links">

                @if ($isAdmin)
                    <a class="nav-link active" href="#overview">
                        <span class="nav-icon" aria-hidden="true">⌂</span>
                        Dashboard
                    </a>

                    <a class="nav-link" href="{{ route('admin.rooms.index') }}">
                        <span class="nav-icon" aria-hidden="true">▦</span>
                        Data Kamar
                    </a>

                    <a class="nav-link" href="{{ route('admin.residents.index') }}">
                        <span class="nav-icon" aria-hidden="true">♙</span>
                        Data Penghuni
                    </a>

                    <a class="nav-link" href="#resident-bills">
                        <span class="nav-icon" aria-hidden="true">Rp</span>
                        Tagihan Penghuni
                    </a>

                    <a class="nav-link" href="{{ route('admin.keluhan.index') }}">
                        <span class="nav-icon" aria-hidden="true">⚠</span>
                        Kelola Keluhan
                    </a>
                @else
                    <a class="nav-link active" href="#overview">
                        <span class="nav-icon" aria-hidden="true">⌂</span>
                        Dashboard
                    </a>

                    <a class="nav-link" href="#my-payment">
                        <span class="nav-icon" aria-hidden="true">Rp</span>
                        Pembayaran
                    </a>

                    <a class="nav-link" href="#history">
                        <span class="nav-icon" aria-hidden="true">◷</span>
                        Riwayat Pembayaran
                    </a>

                    <a class="nav-link" href="{{ route('keluhan.index') }}">
                        <span class="nav-icon" aria-hidden="true">⚠</span>
                        Keluhan
                    </a>

                    <a class="nav-link" href="{{ route('profil') }}">
                        <span class="nav-icon" aria-hidden="true">♙</span>
                        Profil 
                    </a>

                @endif


                <form class="mobile-logout" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-link" type="submit">
                        <span class="nav-icon" aria-hidden="true">↪</span>
                        Keluar
                    </button>
                </form>

            </nav>

            <div class="sidebar-bottom">
                <div class="account-mini">
                    <strong>{{ $currentUser->name }}</strong>
                    <span>{{ $currentUser->email }}</span>
                </div>

                <form class="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-button" type="submit">
                        Keluar dari akun
                    </button>
                </form>
            </div>

        </aside>

        <main class="main-content" id="overview">

            <div class="content-wrap">

                <header class="page-header">
                    <div>
                        <p class="eyebrow">KOST ATHIA / DASHBOARD</p>
                        <h1>Selamat datang, {{ $currentUser->name }}</h1>
                        <p class="page-subtitle">
                            {{ $isAdmin
                                ? 'Pantau kondisi kamar, penghuni, dan tagihan pembayaran.'
                                : 'Kelola informasi kamar dan pantau tagihan pembayaran Anda.' }}
                        </p>
                    </div>

                    <div class="header-badges">
                        <span class="role-pill">
                            {{ $isAdmin ? 'Administrator' : 'Penghuni' }}
                        </span>

                        @unless ($isAdmin)
                            <span class="badge approved">Status penghuni: Disetujui</span>
                        @endunless
                    </div>
                </header>

                @if (session('success'))
                    <div class="alert success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('info'))
                    <div class="alert info" role="status">
                        {{ session('info') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if ($isAdmin)

                    <section class="stats-grid" aria-label="Ringkasan dashboard">
                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Total Kamar</span>
                                <span class="stat-icon" aria-hidden="true">▦</span>
                            </div>
                            <div class="stat-value">{{ number_format($stats['rooms']) }}</div>
                            <p class="stat-description">Kamar tercatat di database.</p>
                        </article>

                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Kamar Tersedia</span>
                                <span class="stat-icon" aria-hidden="true">✓</span>
                            </div>
                            <div class="stat-value">{{ number_format($stats['availableRooms']) }}</div>
                            <p class="stat-description">Berdasarkan status kamar tersedia.</p>
                        </article>

                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Penghuni Terverifikasi</span>
                                <span class="stat-icon" aria-hidden="true">♙</span>
                            </div>
                            <div class="stat-value">{{ number_format($stats['residents']) }}</div>
                            <p class="stat-description">Akun penghuni dengan pembayaran disetujui.</p>
                        </article>

                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Menunggu Verifikasi</span>
                                <span class="stat-icon" aria-hidden="true">◷</span>
                            </div>
                            <div class="stat-value">{{ number_format($stats['pendingPayments']) }}</div>
                            <p class="stat-description">Bukti pembayaran yang menunggu pemeriksaan.</p>
                        </article>
                    </section>

                    <section class="section" id="payments">
                        <div class="section-heading">
                            <div>
                                <h2>Pembayaran</h2>
                                <p>Pantau pembayaran awal dan tagihan sewa penghuni Kost Athia.</p>
                            </div>
                        </div>

                        <div class="panel" id="initial-payments" style="margin-bottom:16px;">
                            <!-- <div class="panel-body" style="border-bottom:1px solid var(--line);">
                                <h3 style="margin:0; font-size:14px; font-weight:700;">Verifikasi Pembayaran Awal</h3>
                            </div>-->

                            @if ($payments->isEmpty())
                                
                            @else 
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Penghuni</th>
                                                <th>Status</th>
                                                <th>Catatan Admin</th>
                                                <th>Bukti</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($payments as $payment)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $payment->name }}</strong>
                                                        <br>
                                                        <span class="muted">{{ $payment->email }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($payment->payment_status === 'approved')
                                                            <span class="badge approved">Disetujui</span>
                                                        @elseif ($payment->payment_status === 'rejected')
                                                            <span class="badge rejected">Ditolak</span>
                                                        @elseif ($payment->payment_status === 'submitted')
                                                            <span class="badge waiting">Menunggu verifikasi</span>
                                                        @else
                                                            <span class="badge neutral">Belum mengunggah</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $payment->payment_note ?: '—' }}</td>
                                                    <td>
                                                        @if ($payment->payment_proof)
                                                            <a class="button secondary small"
                                                                href="{{ route('admin.payment.proof', $payment) }}"
                                                                target="_blank"
                                                                rel="noopener">
                                                                Lihat Bukti
                                                            </a>
                                                        @else
                                                            <span class="muted">Belum mengunggah</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($payment->payment_status === 'submitted' && $payment->payment_proof)
                                                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                                                <form action="{{ route('admin.payment.verify', $payment) }}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="approved">
                                                                    <button class="button small" type="submit">Setujui</button>
                                                                </form>
                                                                <form action="{{ route('admin.payment.verify', $payment) }}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="rejected">
                                                                    <input name="note" required maxlength="1000" placeholder="Alasan penolakan"
                                                                        aria-label="Alasan penolakan untuk {{ $payment->name }}">
                                                                    <button class="button danger small" type="submit">Tolak</button>
                                                                </form>
                                                            </div>
                                                        @elseif (in_array($payment->payment_status, ['approved', 'rejected'], true))
                                                            <span class="muted">Sudah diproses</span>
                                                        @else
                                                            <span class="muted">Menunggu bukti pembayaran</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <div class="panel" id="resident-bills">
                            <div class="panel-body" style="border-bottom:1px solid var(--line);">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:15px; flex-wrap:wrap;">
                                    <div>
                                        <h3 style="margin:0; font-size:14px; font-weight:700;">Tagihan Penghuni</h3>
                                        <p style="margin:4px 0 0; color:var(--muted); font-size:11px;">
                                            Daftar tagihan sewa yang dibuat untuk penghuni.
                                        </p>
                                    </div>

                                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                                        <span class="badge neutral">{{ $tagihans->count() }} tagihan</span>
                                        <a class="button small" href="{{ route('admin.tagihan.create') }}">Buat Tagihan</a>
                                    </div>
                                </div>
                            </div>

                           @if ($tagihans->isEmpty())
                                <div class="empty-state">
                                    <strong>Belum ada tagihan.</strong>
                                    Tagihan penghuni yang sudah dibuat akan muncul di sini.
                                </div>
                            @else
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Penghuni</th>
                                                <th>Kamar</th>
                                                <th>Jenis</th>
                                                <th>Periode</th>
                                                <th>Nominal</th>
                                                <th>Jatuh Tempo</th>
                                                <th>Status Pembayaran</th>
                                                <th>Status Penghuni</th>
                                                <th>Catatan Admin</th>
                                                <th>Bukti</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tagihans as $tagihan)
                                                <tr>
                                                    <td>#{{ $tagihan->id }}</td>
                                                    <td>
                                                        <strong>{{ $tagihan->user?->name ?? 'Pengguna tidak tersedia' }}</strong>
                                                        <br>
                                                        <span class="muted">{{ $tagihan->user?->email ?? '—' }}</span>
                                                    </td>
                                                    <td>
                                                        <strong>{{ $tagihan->room?->kode_kamar ?? '—' }}</strong>
                                                        @if ($tagihan->room?->nama)
                                                            <br>
                                                            <span class="muted">{{ $tagihan->room->nama }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $tagihan->jenis_pembayaran ?: '—' }}</td>
                                                    <td>{{ $tagihan->periode ?: '—' }}</td>
                                                    <td><strong>Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}</strong></td>
                                                    <td>{{ $tagihan->jatuh_tempo?->format('d M Y') ?? '—' }}</td>
                                                    <td>
                                                        @if ($tagihan->status === 'lunas')
                                                            <span class="badge approved">Lunas</span>
                                                        @elseif ($tagihan->status === 'menunggu_verifikasi')
                                                            <span class="badge waiting">Menunggu verifikasi</span>
                                                        @elseif ($tagihan->status === 'ditolak')
                                                            <span class="badge rejected">Ditolak</span>
                                                        @elseif ($tagihan->status === 'belum_bayar')
                                                            <span class="badge neutral">Belum bayar</span>
                                                        @else
                                                            <span class="badge neutral">
                                                                {{ ucfirst(str_replace('_', ' ', $tagihan->status ?: 'status tidak tersedia')) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($tagihan->user?->payment_status === 'approved')
                                                            <span class="badge approved">Disetujui</span>
                                                        @else
                                                            <span class="badge waiting">Menunggu persetujuan</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $tagihan->catatan ?: '—' }}</td>
                                                    <td>
                                                        @if ($tagihan->bukti_pembayaran)
                                                            <a class="button secondary small"
                                                                href="{{ route('admin.tagihan.proof', $tagihan) }}"
                                                                target="_blank"
                                                                rel="noopener">
                                                                Lihat Bukti
                                                            </a>
                                                        @else
                                                            <span class="muted">Belum ada</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($tagihan->status === 'menunggu_verifikasi')
                                                            <div style="display:flex; gap:6px;">
                                                                <form action="{{ route('admin.tagihan.verify', $tagihan) }}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="lunas">
                                                                    <button class="button small"
                                                                        type="submit"
                                                                        onclick="return confirm('Verifikasi pembayaran tagihan ini?')">
                                                                        Verifikasi
                                                                    </button>
                                                                </form>

                                                                <button class="button danger small btn-reject"
                                                                    type="button"
                                                                    data-url="{{ route('admin.tagihan.verify', $tagihan) }}"
                                                                    data-label="#{{ $tagihan->id }} - {{ $tagihan->user?->name ?? 'Penghuni' }}">
                                                                    Tolak
                                                                </button>
                                                            </div>
                                                        @elseif ($tagihan->status === 'lunas')
                                                            <span class="muted">Sudah lunas</span>
                                                        @elseif ($tagihan->status === 'ditolak')
                                                            <span class="muted">Ditolak</span>
                                                        @else
                                                            <span class="muted">Belum ada pembayaran</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <div id="rejectModal" style="display:none; position:fixed; inset:0; z-index:50; background:rgba(0,0,0,.5); align-items:center; justify-content:center; padding:16px;">
                                <div style="width:100%; max-width:420px; background:#fff; border-radius:10px; padding:20px;">
                                    <h3 style="margin:0 0 4px;">Alasan Penolakan</h3>
                                    <p id="rejectLabel" class="muted" style="margin:0 0 12px; font-size:12px;"></p>
                                    <form id="rejectForm" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <textarea name="catatan" rows="3" required placeholder="Wajib tulis alasan penolakan..." style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"></textarea>
                                        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:12px;">
                                            <button type="button" id="batalTolak" class="button secondary small">Batal</button>
                                            <button type="submit" class="button danger small">Kirim Penolakan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <script>
                                const modal = document.getElementById('rejectModal');
                                const form = document.getElementById('rejectForm');
                                const label = document.getElementById('rejectLabel');

                                document.querySelectorAll('.btn-reject').forEach(tombol => {
                                    tombol.onclick = function() {
                                        form.action = this.dataset.url;
                                        label.textContent = this.dataset.label;
                                        modal.style.display = 'flex';
                                    };
                                });

                                document.getElementById('batalTolak').onclick = () => modal.style.display = 'none';
                            </script>
                        </div>

                        <!-- <p class="notice">
                            Pembayaran awal dan tagihan sewa merupakan dua data yang berbeda.
                            Pembayaran awal tetap menggunakan sistem verifikasi bukti pembayaran,
                            sedangkan tagihan digunakan untuk mencatat pembayaran sewa penghuni.
                        </p> -->
                    </section>

                    <section class="section" id="rooms">
                        <div class="section-heading">
                            <div>
                                <h2>Data kamar</h2>
                                <p>Informasi kamar yang tersimpan di database Kost Athia.</p>
                            </div>
                            <!-- <a class="button secondary" href="{{ route('admin.rooms.index') }}">
                                Kelola Data Kamar
                            </a> -->
                        </div>

                        <div class="panel">
                            @if ($rooms->isEmpty())
                                <div class="empty-state">
                                    <strong>Belum ada data kamar.</strong>
                                    Kamar akan tampil setelah tersedia di database.
                                </div>
                            @else
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Kode</th>
                                                <th>Nama Kamar</th>
                                                <th>Lokasi</th>
                                                <th>Harga</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($rooms as $room)
                                                <tr>
                                                    @php($roomStatus = $room->displayStatus())
                                                    <td><strong>{{ $room->kode_kamar }}</strong></td>
                                                    <td>{{ $room->nama }}</td>
                                                    <td>{{ $room->lokasi }}</td>
                                                    <td>Rp {{ number_format($room->harga, 0, ',', '.') }}</td>
                                                    <td>
                                                        <span class="badge
                                                            {{ $roomStatus === 'tersedia'
                                                                ? 'available'
                                                                : ($roomStatus === 'terisi'
                                                                    ? 'occupied'
                                                                    : 'neutral') }}">
                                                            {{ $roomStatusLabels[$roomStatus] ?? ucfirst($roomStatus) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </section>

                    <section class="section" id="residents">
                        <div class="section-heading">
                            <div>
                                <h2>Data penghuni</h2>
                                <p>Akun dengan role user; status pembayaran ditampilkan sebagai status verifikasi yang tersedia.</p>
                            </div>
                            <!-- <a class="button secondary" href="{{ route('admin.residents.index') }}">
                                Kelola Data Penghuni
                            </a> -->
                        </div>

                        <div class="panel">
                            @if ($residents->isEmpty())
                                <div class="empty-state">
                                    <strong>Belum ada akun penghuni.</strong>
                                    Akun pengguna akan muncul di sini.
                                </div>
                            @else
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Status pembayaran</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($residents as $resident)
                                                <tr>
                                                    <td><strong>{{ $resident->name }}</strong></td>
                                                    <td>{{ $resident->email }}</td>
                                                    <td>
                                                        <span class="badge {{ $resident->payment_status === 'approved' ? 'approved' : 'waiting' }}">
                                                            {{ $residentStatusLabels[$resident->payment_status] ?? 'Menunggu persetujuan' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </section>

                @else

                    <section class="section" id="my-payment">
                        <div class="section-heading">
                            <div>
                                <h2>Pembayaran</h2>
                                <p>Tagihan sewa kamar Anda.</p>
                            </div>
                        </div>

                        <div class="panel">
                            @if ($tagihans->isEmpty())
                                <div class="empty-state">
                                    <strong>Belum ada tagihan.</strong>
                                    Saat ini belum ada tagihan yang harus dibayar.
                                </div>
                            @else
                                <div class="panel-body">
                                    <article class="info-card">
                                        <h3>Tagihan Anda</h3>
                                        <dl class="detail-list">
                                            <div class="detail-row">
                                                <dt>Jenis pembayaran</dt>
                                                <dd>{{ $tagihanAktif->jenis_pembayaran }}</dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Kamar</dt>
                                                <dd>
                                                    {{ $tagihanAktif->room?->kode_kamar ?? '—' }}
                                                    @if ($tagihanAktif->room?->nama)
                                                        - {{ $tagihanAktif->room->nama }}
                                                    @endif
                                                </dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Periode</dt>
                                                <dd>{{ $tagihanAktif->periode }}</dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Nominal</dt>
                                                <dd>Rp {{ number_format($tagihanAktif->nominal, 0, ',', '.') }}</dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Jatuh tempo</dt>
                                                <dd>{{ $tagihanAktif->jatuh_tempo?->format('d M Y') ?? '—' }}</dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Status</dt>
                                                <dd>
                                                    @if ($tagihanAktif->status === 'lunas')
                                                        <span class="badge approved">Lunas</span>
                                                    @elseif ($tagihanAktif->status === 'menunggu_verifikasi')
                                                        <span class="badge waiting">Menunggu verifikasi</span>
                                                    @elseif ($tagihanAktif->status === 'ditolak')
                                                        <span class="badge rejected">Ditolak</span>
                                                    @elseif ($tagihanAktif->status === 'belum_bayar')
                                                        <span class="badge neutral">Belum bayar</span>
                                                    @else
                                                        <span class="badge neutral">
                                                            {{ ucfirst(str_replace('_', ' ', $tagihanAktif->status ?: 'Status tidak tersedia')) }}
                                                        </span>
                                                    @endif
                                                </dd>
                                            </div>
                                        </dl>

                                        @if ($tagihanAktif->status === 'ditolak' && $tagihanAktif->catatan)
                                            <div class="notice warning">
                                                <strong>Catatan admin:</strong>
                                                {{ $tagihanAktif->catatan }}
                                            </div>
                                        @elseif ($tagihanAktif->status === 'menunggu_verifikasi')
                                            <div class="notice">
                                                Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.
                                            </div>
                                        @elseif ($tagihanAktif->status === 'lunas')
                                            <div class="notice">
                                                Tagihan ini sudah lunas.
                                            </div>
                                        @endif

                                        @if (in_array($tagihanAktif->status, ['belum_bayar', 'ditolak'], true))
                                            <a href="{{ route('tagihan.show', $tagihanAktif->id) }}"
                                                class="button"
                                                style="margin-top: 14px;">
                                                Bayar Sekarang
                                            </a>
                                        @endif
                                    </article>
                                </div>
                            @endif
                        </div>
                    </section>

                    <section class="section" id="my-room">
                        <div class="section-heading">
                            <div>
                                <h2>Kamar yang Dibooking</h2>
                                <p>Informasi kamar yang Anda pilih saat melakukan booking.</p>
                            </div>
                        </div>

                        <div class="panel">
                            @if ($bookings->isEmpty())
                                <div class="empty-state">
                                    <strong>Belum ada kamar yang dibooking.</strong>
                                    <p>Saat ini belum ada data booking kamar pada akun Anda.</p>
                                </div>
                            @else
                                <div class="panel-body">
                                    @foreach ($bookings as $booking)
                                        <div class="info-card" style="margin-bottom: 15px;">
                                            <div class="detail-list">
                                                <div class="detail-row">
                                                    <span>Kode Kamar</span>
                                                    <strong>{{ $booking->room?->kode_kamar ?? '—' }}</strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Nama Kamar</span>
                                                    <strong>{{ $booking->room?->nama ?? '—' }}</strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Harga Kamar</span>
                                                    <strong>
                                                        @if ($booking->room?->harga !== null)
                                                            Rp {{ number_format($booking->room->harga, 0, ',', '.') }}
                                                        @else
                                                            —
                                                        @endif
                                                    </strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Tanggal booking</span>
                                                    <strong>{{ $booking->created_at?->format('d M Y, H:i') ?? '—' }}</strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Status booking</span>
                                                    <strong>
                                                        @if ($booking->status === 'approved')
                                                            Disetujui
                                                        @elseif ($booking->status === 'menunggu_verifikasi')
                                                            Menunggu verifikasi
                                                        @else
                                                            Menunggu konfirmasi
                                                        @endif
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>

                    <section class="section" id="history">
                        <div class="section-heading">
                            <div>
                                <h2>Riwayat Pembayaran</h2>
                                <p>Informasi pembayaran yang tersimpan pada akun Anda.</p>
                            </div>
                        </div>

                        <div class="panel">
                            @if ($tagihans->isNotEmpty())
                                <div class="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>ID Tagihan</th>
                                                <th>Jenis Pembayaran</th>
                                                <th>Periode</th>
                                                <th>Jatuh Tempo</th>
                                                <th>Tanggal pembayaran</th>
                                                <th>Nominal</th>
                                                <th>Status</th>
                                                <th>Pembaruan data</th>
                                                <th>Detail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tagihans as $tagihan)
                                                <tr>
                                                    <td>#{{ $tagihan->id }}</td>
                                                    <td>{{ $tagihan->jenis_pembayaran ?: '—' }}</td>
                                                    <td>{{ $tagihan->periode ?: '—' }}</td>
                                                    <td>{{ $tagihan->jatuh_tempo?->format('d M Y') ?? '—' }}</td>
                                                    <td>{{ $tagihan->tanggal_bayar?->format('d M Y, H:i') ?? '—' }}</td>
                                                    <td>
                                                        @if ($tagihan->nominal !== null)
                                                            Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                                                        @else
                                                            —
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($tagihan->status === 'lunas')
                                                            <span class="badge approved">Lunas</span>
                                                        @elseif ($tagihan->status === 'menunggu_verifikasi')
                                                            <span class="badge waiting">Menunggu verifikasi</span>
                                                        @elseif ($tagihan->status === 'ditolak')
                                                            <span class="badge rejected">Ditolak</span>
                                                        @elseif ($tagihan->status === 'belum_bayar')
                                                            <span class="badge neutral">Belum bayar</span>
                                                        @else
                                                            <span class="badge neutral">
                                                                {{ ucfirst(str_replace('_', ' ', $tagihan->status ?: 'Status tidak tersedia')) }}
                                                            </span>
                                                        @endif

                                                        @if ($tagihan->status === 'ditolak' && $tagihan->catatan)
                                                            <br>
                                                            <span class="muted">{{ $tagihan->catatan }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $tagihan->updated_at?->format('d M Y, H:i') ?? '—' }}</td>
                                                    <td>
                                                        <a class="button secondary small"
                                                            href="{{ route('tagihan.show', $tagihan) }}">
                                                            Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="empty-state">
                                    <strong>Belum ada tagihan untuk ditampilkan.</strong>
                                    Riwayat pembayaran sewa akan muncul setelah admin membuat tagihan.
                                </div>
                            @endif
                        </div>
                    </section>

                @endif

            </div>

        </main>

    </div>

    <script>
        document
            .querySelectorAll('.nav-link[href^="#"]')
            .forEach((link) => {
                link.addEventListener('click', () => {
                    document
                        .querySelectorAll('.nav-link.active')
                        .forEach((activeLink) => {
                            activeLink.classList.remove('active');
                        });
                    link.classList.add('active');
                });
            });
    </script>

</body>

</html>
