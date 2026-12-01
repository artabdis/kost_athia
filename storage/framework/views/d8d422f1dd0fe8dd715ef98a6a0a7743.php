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
    <link rel="stylesheet" href="<?php echo e(asset('css/athia-theme.css')); ?>">
</head>

<body>

    <?php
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
            'belum_dikonfirmasi' => 'Belum dikonfirmasi',
        ];
    ?>

    <div class="app-shell">

        <aside class="sidebar" aria-label="Navigasi dashboard">

            <a class="brand" href="<?php echo e(route('dashboard')); ?>">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span>Kost Athia</span>
            </a>

            <p class="nav-label">
                Menu <?php echo e($isAdmin ? 'Admin' : 'Penghuni'); ?>

            </p>

            <nav class="nav-links">

                <?php if($isAdmin): ?>
                    <a class="nav-link active" href="#overview">
                        <span class="nav-icon" aria-hidden="true">⌂</span>
                        Dashboard
                    </a>

                    <a class="nav-link" href="<?php echo e(route('admin.rooms.index')); ?>">
                        <span class="nav-icon" aria-hidden="true">▦</span>
                        Data Kamar
                    </a>

                    <a class="nav-link" href="<?php echo e(route('admin.residents.index')); ?>">
                        <span class="nav-icon" aria-hidden="true">♙</span>
                        Data Penghuni
                    </a>

                    <a class="nav-link" href="#resident-bills">
                        <span class="nav-icon" aria-hidden="true">Rp</span>
                        Tagihan Penghuni
                    </a>

                    <a class="nav-link" href="<?php echo e(route('admin.keluhan.index')); ?>">
                        <span class="nav-icon" aria-hidden="true">⚠</span>
                        Keluhan
                    </a>
                <?php else: ?>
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

                    <a class="nav-link" href="<?php echo e(route('keluhan.index')); ?>">
                        <span class="nav-icon" aria-hidden="true">⚠</span>
                        Keluhan
                    </a>

                    <a class="nav-link" href="<?php echo e(route('profil')); ?>">
                        <span class="nav-icon" aria-hidden="true">♙</span>
                        Profil Saya
                    </a>

                <?php endif; ?>


                <form class="mobile-logout" action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="nav-link" type="submit">
                        <span class="nav-icon" aria-hidden="true">↪</span>
                        Keluar
                    </button>
                </form>

            </nav>

            <div class="sidebar-bottom">
                <div class="account-mini">
                    <strong><?php echo e($currentUser->name); ?></strong>
                    <span><?php echo e($currentUser->email); ?></span>
                </div>

                <form class="logout-form" action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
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
                        <h1>Selamat datang, <?php echo e($currentUser->name); ?></h1>
                        <p class="page-subtitle">
                            <?php echo e($isAdmin
                                ? 'Pantau kondisi kamar, penghuni, dan tagihan pembayaran.'
                                : 'Kelola informasi kamar dan pantau tagihan pembayaran Anda.'); ?>

                        </p>
                    </div>

                    <div class="header-badges">
                        <span class="role-pill">
                            <?php echo e($isAdmin ? 'Administrator' : 'Penghuni'); ?>

                        </span>

                        <?php if (! ($isAdmin)): ?>
                            <span class="badge approved">Status penghuni: Disetujui</span>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if(session('success')): ?>
                    <div class="alert success" role="status">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('info')): ?>
                    <div class="alert info" role="status">
                        <?php echo e(session('info')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert error" role="alert">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <?php if($isAdmin): ?>

                    <section class="stats-grid" aria-label="Ringkasan dashboard">
                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Total Kamar</span>
                                <span class="stat-icon" aria-hidden="true">▦</span>
                            </div>
                            <div class="stat-value"><?php echo e(number_format($stats['rooms'])); ?></div>
                            <p class="stat-description">Kamar tercatat di database.</p>
                        </article>

                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Kamar Tersedia</span>
                                <span class="stat-icon" aria-hidden="true">✓</span>
                            </div>
                            <div class="stat-value"><?php echo e(number_format($stats['availableRooms'])); ?></div>
                            <p class="stat-description">Berdasarkan status kamar tersedia.</p>
                        </article>

                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Penghuni Terverifikasi</span>
                                <span class="stat-icon" aria-hidden="true">♙</span>
                            </div>
                            <div class="stat-value"><?php echo e(number_format($stats['residents'])); ?></div>
                            <p class="stat-description">Akun penghuni dengan pembayaran disetujui.</p>
                        </article>

                        <article class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">Menunggu Verifikasi</span>
                                <span class="stat-icon" aria-hidden="true">◷</span>
                            </div>
                            <div class="stat-value"><?php echo e(number_format($stats['pendingPayments'])); ?></div>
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
                                        <span class="badge neutral"><?php echo e($tagihans->count()); ?> tagihan</span>
                                        <a class="button small" href="<?php echo e(route('admin.tagihan.create')); ?>">Buat Tagihan</a>
                                    </div>
                                </div>
                            </div>

                            <?php if($tagihans->isEmpty()): ?>
                                <div class="empty-state">
                                    <strong>Belum ada tagihan.</strong>
                                    Tagihan penghuni yang sudah dibuat akan muncul di sini.
                                </div>
                            <?php else: ?>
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
                                            <?php $__currentLoopData = $tagihans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tagihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>#<?php echo e($tagihan->id); ?></td>
                                                    <td>
                                                        <strong><?php echo e($tagihan->user?->name ?? 'Pengguna tidak tersedia'); ?></strong>
                                                        <br>
                                                        <span class="muted"><?php echo e($tagihan->user?->email ?? '—'); ?></span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo e($tagihan->room?->kode_kamar ?? '—'); ?></strong>
                                                        <?php if($tagihan->room?->nama): ?>
                                                            <br>
                                                            <span class="muted"><?php echo e($tagihan->room->nama); ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo e($tagihan->jenis_pembayaran ?: '—'); ?></td>
                                                    <td><?php echo e($tagihan->periode ?: '—'); ?></td>
                                                    <td><strong>Rp <?php echo e(number_format($tagihan->nominal, 0, ',', '.')); ?></strong></td>
                                                    <td><?php echo e($tagihan->jatuh_tempo?->format('d M Y') ?? '—'); ?></td>
                                                    <td>
                                                        <?php if($tagihan->status === 'lunas'): ?>
                                                            <span class="badge approved">Lunas</span>
                                                        <?php elseif($tagihan->status === 'menunggu_verifikasi'): ?>
                                                            <span class="badge waiting">Menunggu verifikasi</span>
                                                        <?php elseif($tagihan->status === 'ditolak'): ?>
                                                            <span class="badge rejected">Ditolak</span>
                                                        <?php elseif($tagihan->status === 'belum_bayar'): ?>
                                                            <span class="badge neutral">Belum bayar</span>
                                                        <?php else: ?>
                                                            <span class="badge neutral">
                                                                <?php echo e(ucfirst(str_replace('_', ' ', $tagihan->status ?: 'status tidak tersedia'))); ?>

                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if($tagihan->user?->payment_status === 'approved'): ?>
                                                            <span class="badge approved">Disetujui</span>
                                                        <?php else: ?>
                                                            <span class="badge waiting">Menunggu persetujuan</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo e($tagihan->catatan ?: '—'); ?></td>
                                                    <td>
                                                        <?php if($tagihan->bukti_pembayaran): ?>
                                                            <a class="button secondary small"
                                                                href="<?php echo e(route('admin.tagihan.proof', $tagihan)); ?>"
                                                                target="_blank"
                                                                rel="noopener">
                                                                Lihat Bukti
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="muted">Belum ada</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <a class="button secondary small"
                                                            href="<?php echo e(route('tagihan.show', $tagihan)); ?>">
                                                            Detail
                                                        </a>

                                                        <?php if($tagihan->status === 'menunggu_verifikasi'): ?>
                                                            <form action="<?php echo e(route('admin.tagihan.verify', $tagihan)); ?>"
                                                                method="POST"
                                                                style="display:flex; gap:6px; margin-top:7px;">
                                                                <?php echo csrf_field(); ?>
                                                                <button class="button small"
                                                                    type="submit"
                                                                    name="status"
                                                                    value="lunas"
                                                                    onclick="return confirm('Verifikasi pembayaran tagihan ini?')">
                                                                    Verifikasi
                                                                </button>
                                                                <button class="button danger small"
                                                                    type="submit"
                                                                    name="status"
                                                                    value="ditolak"
                                                                    onclick="return confirm('Tolak pembayaran tagihan ini?')">
                                                                    Tolak
                                                                </button>
                                                            </form>
                                                        <?php elseif($tagihan->status === 'lunas'): ?>
                                                            <br><span class="muted">Sudah lunas</span>
                                                        <?php elseif($tagihan->status === 'ditolak'): ?>
                                                            <br><span class="muted">Ditolak</span>
                                                        <?php else: ?>
                                                            <br><span class="muted">Belum ada pembayaran</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <p class="notice">
                            Pembayaran awal dan tagihan sewa merupakan dua data yang berbeda.
                            Pembayaran awal tetap menggunakan sistem verifikasi bukti pembayaran,
                            sedangkan tagihan digunakan untuk mencatat pembayaran sewa penghuni.
                        </p>
                    </section>

                    <section class="section" id="rooms">
                        <div class="section-heading">
                            <div>
                                <h2>Data kamar</h2>
                                <p>Informasi kamar yang tersimpan di database Kost Athia.</p>
                            </div>
                            
                        </div>

                        <div class="panel">
                            <?php if($rooms->isEmpty()): ?>
                                <div class="empty-state">
                                    <strong>Belum ada data kamar.</strong>
                                    Kamar akan tampil setelah tersedia di database.
                                </div>
                            <?php else: ?>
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
                                            <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><strong><?php echo e($room->kode_kamar); ?></strong></td>
                                                    <td><?php echo e($room->nama); ?></td>
                                                    <td><?php echo e($room->lokasi); ?></td>
                                                    <td>Rp <?php echo e(number_format($room->harga, 0, ',', '.')); ?></td>
                                                    <td>
                                                        <span class="badge
                                                            <?php echo e($room->status === 'tersedia'
                                                                ? 'available'
                                                                : ($room->status === 'terisi'
                                                                    ? 'occupied'
                                                                    : 'neutral')); ?>">
                                                            <?php echo e($roomStatusLabels[$room->status] ?? ucfirst($room->status)); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="section" id="residents">
                        <div class="section-heading">
                            <div>
                                <h2>Data penghuni</h2>
                                <p>Akun dengan role user; status pembayaran ditampilkan sebagai status verifikasi yang tersedia.</p>
                            </div>
                            
                        </div>

                        <div class="panel">
                            <?php if($residents->isEmpty()): ?>
                                <div class="empty-state">
                                    <strong>Belum ada akun penghuni.</strong>
                                    Akun pengguna akan muncul di sini.
                                </div>
                            <?php else: ?>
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
                                            <?php $__currentLoopData = $residents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><strong><?php echo e($resident->name); ?></strong></td>
                                                    <td><?php echo e($resident->email); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo e($resident->payment_status === 'approved' ? 'approved' : 'waiting'); ?>">
                                                            <?php echo e($residentStatusLabels[$resident->payment_status] ?? 'Menunggu persetujuan'); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                <?php else: ?>

                    <section class="section" id="my-payment">
                        <div class="section-heading">
                            <div>
                                <h2>Pembayaran</h2>
                                <p>Tagihan sewa kamar Anda.</p>
                            </div>
                        </div>

                        <div class="panel">
                            <?php if($tagihans->isEmpty()): ?>
                                <div class="empty-state">
                                    <strong>Belum ada tagihan.</strong>
                                    Saat ini belum ada tagihan yang harus dibayar.
                                </div>
                            <?php else: ?>
                                <div class="panel-body">
                                    <article class="info-card">
                                        <h3>Tagihan Anda</h3>
                                        <dl class="detail-list">
                                            <div class="detail-row">
                                                <dt>Jenis pembayaran</dt>
                                                <dd><?php echo e($tagihanAktif->jenis_pembayaran); ?></dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Kamar</dt>
                                                <dd>
                                                    <?php echo e($tagihanAktif->room?->kode_kamar ?? '—'); ?>

                                                    <?php if($tagihanAktif->room?->nama): ?>
                                                        - <?php echo e($tagihanAktif->room->nama); ?>

                                                    <?php endif; ?>
                                                </dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Periode</dt>
                                                <dd><?php echo e($tagihanAktif->periode); ?></dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Nominal</dt>
                                                <dd>Rp <?php echo e(number_format($tagihanAktif->nominal, 0, ',', '.')); ?></dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Jatuh tempo</dt>
                                                <dd><?php echo e($tagihanAktif->jatuh_tempo?->format('d M Y') ?? '—'); ?></dd>
                                            </div>
                                            <div class="detail-row">
                                                <dt>Status</dt>
                                                <dd>
                                                    <?php if($tagihanAktif->status === 'lunas'): ?>
                                                        <span class="badge approved">Lunas</span>
                                                    <?php elseif($tagihanAktif->status === 'menunggu_verifikasi'): ?>
                                                        <span class="badge waiting">Menunggu verifikasi</span>
                                                    <?php elseif($tagihanAktif->status === 'ditolak'): ?>
                                                        <span class="badge rejected">Ditolak</span>
                                                    <?php elseif($tagihanAktif->status === 'belum_bayar'): ?>
                                                        <span class="badge neutral">Belum bayar</span>
                                                    <?php else: ?>
                                                        <span class="badge neutral">
                                                            <?php echo e(ucfirst(str_replace('_', ' ', $tagihanAktif->status ?: 'Status tidak tersedia'))); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                </dd>
                                            </div>
                                        </dl>

                                        <?php if($tagihanAktif->status === 'ditolak' && $tagihanAktif->catatan): ?>
                                            <div class="notice warning">
                                                <strong>Catatan admin:</strong>
                                                <?php echo e($tagihanAktif->catatan); ?>

                                            </div>
                                        <?php elseif($tagihanAktif->status === 'menunggu_verifikasi'): ?>
                                            <div class="notice">
                                                Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.
                                            </div>
                                        <?php elseif($tagihanAktif->status === 'lunas'): ?>
                                            <div class="notice">
                                                Tagihan ini sudah lunas.
                                            </div>
                                        <?php endif; ?>

                                        <?php if(in_array($tagihanAktif->status, ['belum_bayar', 'ditolak'], true)): ?>
                                            <a href="<?php echo e(route('tagihan.show', $tagihanAktif->id)); ?>"
                                                class="button"
                                                style="margin-top: 14px;">
                                                Bayar Sekarang
                                            </a>
                                        <?php endif; ?>
                                    </article>
                                </div>
                            <?php endif; ?>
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
                            <?php if($bookings->isEmpty()): ?>
                                <div class="empty-state">
                                    <strong>Belum ada kamar yang dibooking.</strong>
                                    <p>Saat ini belum ada data booking kamar pada akun Anda.</p>
                                </div>
                            <?php else: ?>
                                <div class="panel-body">
                                    <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="info-card" style="margin-bottom: 15px;">
                                            <div class="detail-list">
                                                <div class="detail-row">
                                                    <span>Kode Kamar</span>
                                                    <strong><?php echo e($booking->room?->kode_kamar ?? '—'); ?></strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Nama Kamar</span>
                                                    <strong><?php echo e($booking->room?->nama ?? '—'); ?></strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Harga Kamar</span>
                                                    <strong>
                                                        <?php if($booking->room?->harga !== null): ?>
                                                            Rp <?php echo e(number_format($booking->room->harga, 0, ',', '.')); ?>

                                                        <?php else: ?>
                                                            —
                                                        <?php endif; ?>
                                                    </strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Tanggal booking</span>
                                                    <strong><?php echo e($booking->created_at?->format('d M Y, H:i') ?? '—'); ?></strong>
                                                </div>
                                                <div class="detail-row">
                                                    <span>Status booking</span>
                                                    <strong>
                                                        <?php if($booking->status === 'approved'): ?>
                                                            Disetujui
                                                        <?php elseif($booking->status === 'menunggu_verifikasi'): ?>
                                                            Menunggu verifikasi
                                                        <?php else: ?>
                                                            Menunggu konfirmasi
                                                        <?php endif; ?>
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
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
                            <?php if($tagihans->isNotEmpty()): ?>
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
                                            <?php $__currentLoopData = $tagihans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tagihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>#<?php echo e($tagihan->id); ?></td>
                                                    <td><?php echo e($tagihan->jenis_pembayaran ?: '—'); ?></td>
                                                    <td><?php echo e($tagihan->periode ?: '—'); ?></td>
                                                    <td><?php echo e($tagihan->jatuh_tempo?->format('d M Y') ?? '—'); ?></td>
                                                    <td><?php echo e($tagihan->tanggal_bayar?->format('d M Y, H:i') ?? '—'); ?></td>
                                                    <td>
                                                        <?php if($tagihan->nominal !== null): ?>
                                                            Rp <?php echo e(number_format($tagihan->nominal, 0, ',', '.')); ?>

                                                        <?php else: ?>
                                                            —
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if($tagihan->status === 'lunas'): ?>
                                                            <span class="badge approved">Lunas</span>
                                                        <?php elseif($tagihan->status === 'menunggu_verifikasi'): ?>
                                                            <span class="badge waiting">Menunggu verifikasi</span>
                                                        <?php elseif($tagihan->status === 'ditolak'): ?>
                                                            <span class="badge rejected">Ditolak</span>
                                                        <?php elseif($tagihan->status === 'belum_bayar'): ?>
                                                            <span class="badge neutral">Belum bayar</span>
                                                        <?php else: ?>
                                                            <span class="badge neutral">
                                                                <?php echo e(ucfirst(str_replace('_', ' ', $tagihan->status ?: 'Status tidak tersedia'))); ?>

                                                            </span>
                                                        <?php endif; ?>

                                                        <?php if($tagihan->status === 'ditolak' && $tagihan->catatan): ?>
                                                            <br>
                                                            <span class="muted"><?php echo e($tagihan->catatan); ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo e($tagihan->updated_at?->format('d M Y, H:i') ?? '—'); ?></td>
                                                    <td>
                                                        <a class="button secondary small"
                                                            href="<?php echo e(route('tagihan.show', $tagihan)); ?>">
                                                            Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <strong>Belum ada tagihan untuk ditampilkan.</strong>
                                    Riwayat pembayaran sewa akan muncul setelah admin membuat tagihan.
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                <?php endif; ?>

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
<?php /**PATH C:\laragon\www\kost_athia\resources\views/dashboard.blade.php ENDPATH**/ ?>