<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - Kost Athia</title>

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
            --red: #992b2b;
            --red-light: #fae8e8;
        }

        * {
            box-sizing: border-box;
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
            width: min(920px, 100%);
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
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
            font-size: clamp(26px, 3vw, 32px);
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

        .panel {
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--surface);
            box-shadow: 0 1px 3px rgba(28, 28, 26, .03);
            padding: 24px;
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--line);
        }

        .avatar {
            display: grid;
            width: 56px;
            height: 56px;
            flex: 0 0 auto;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 50%;
            background: var(--olive-soft);
            color: var(--olive);
            font-size: 19px;
            font-weight: 700;
        }

        .profile-card strong {
            display: block;
            font-size: 16px;
            font-weight: 600;
        }

        .profile-card span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 13px;
        }

        .profile-photo {
            display: block;
            width: 62px;
            height: 62px;
            flex: 0 0 auto;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--line);
        }

        .profile-form {
            display: grid;
            gap: 16px;
            margin-top: 22px;
        }

        .profile-field {
            display: grid;
            gap: 7px;
            max-width: 520px;
        }

        .profile-field label {
            color: #363530;
            font-size: 12px;
            font-weight: 600;
        }

        .profile-field input {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 9px 12px;
            background: #ffffff;
            color: var(--ink);
        }

        .profile-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 4px;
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
            padding: 8px 16px;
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
            padding: 6px 12px;
            font-size: 11px;
        }

        .delete-photo-form {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #efece6;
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

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .nav-links {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .mobile-logout {
                display: block;
                flex: 0 0 auto;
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
                padding: 24px 16px 40px;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('css/athia-theme.css')); ?>">
</head>

<body>

    <div class="app-shell">

        <aside class="sidebar" aria-label="Navigasi profil">

            <a class="brand" href="<?php echo e(route('dashboard')); ?>">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span>Kost Athia</span>
            </a>

            <p class="nav-label">
                Menu <?php echo e($isAdmin ? 'Admin' : 'Penghuni'); ?>

            </p>

            <nav class="nav-links">

                <a class="nav-link" href="<?php echo e(route('dashboard')); ?>">
                    <span class="nav-icon" aria-hidden="true">⌂</span>
                    Dashboard
                </a>

                <?php if($isAdmin): ?>
                    <a class="nav-link" href="<?php echo e(route('dashboard')); ?>#rooms">
                        <span class="nav-icon" aria-hidden="true">▦</span>
                        Data Kamar
                    </a>
                    <a class="nav-link" href="<?php echo e(route('dashboard')); ?>#residents">
                        <span class="nav-icon" aria-hidden="true">♙</span>
                        Data Penghuni
                    </a>
                    <a class="nav-link" href="<?php echo e(route('dashboard')); ?>#resident-bills">
                        <span class="nav-icon" aria-hidden="true">Rp</span>
                        Tagihan Penghuni
                    </a>
                    <a class="nav-link" href="<?php echo e(route('admin.keluhan.index')); ?>">
                        <span class="nav-icon" aria-hidden="true">⚠</span>
                        Keluhan
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="<?php echo e(route('dashboard')); ?>#my-payment">
                        <span class="nav-icon" aria-hidden="true">Rp</span>
                        Pembayaran
                    </a>
                    <a class="nav-link" href="<?php echo e(route('dashboard')); ?>#history">
                        <span class="nav-icon" aria-hidden="true">◷</span>
                        Riwayat Pembayaran
                    </a>
                    <a class="nav-link" href="<?php echo e(route('keluhan.index')); ?>">
                        <span class="nav-icon" aria-hidden="true">⚠</span>
                        Keluhan
                    </a>
                <?php endif; ?>

                <a class="nav-link active" href="<?php echo e(url('/profil')); ?>">
                    <span class="nav-icon" aria-hidden="true">♙</span>
                    Profil
                </a>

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

        <main class="main-content">

            <div class="content-wrap">

                <header class="page-header">
                    <div>
                        <p class="eyebrow">KOST ATHIA / PROFIL SAYA</p>
                        <h1>Profil Saya</h1>
                        <p class="page-subtitle">Kelola nama, email, dan foto profil akun Anda.</p>
                    </div>

                    <a class="button secondary" href="<?php echo e(route('dashboard')); ?>">
                        &larr; Kembali ke Dashboard
                    </a>
                </header>

                <?php if(session('success')): ?>
                    <div class="alert success" role="status">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert error" role="alert">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <div class="panel">
                    <div class="profile-card">
                        <?php if($currentUser->profile_photo_path &&
                            Storage::disk('public')->exists($currentUser->profile_photo_path)): ?>

                            <img class="profile-photo"
                                src="<?php echo e(asset('storage/' . $currentUser->profile_photo_path)); ?>"
                                alt="Foto profil <?php echo e($currentUser->name); ?>">

                        <?php else: ?>
                            <div class="avatar" aria-hidden="true">
                                <?php echo e(mb_strtoupper(mb_substr($currentUser->name, 0, 1))); ?>

                            </div>
                        <?php endif; ?>

                        <div>
                            <strong><?php echo e($currentUser->name); ?></strong>
                            <span><?php echo e($currentUser->email); ?></span>
                        </div>
                    </div>

                    <form class="profile-form" action="<?php echo e(route('profile.update')); ?>" method="POST"
                        enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="profile-field">
                            <label for="profile-name">Nama</label>
                            <input id="profile-name" type="text" name="name"
                                value="<?php echo e(old('name', $currentUser->name)); ?>" maxlength="255" required>
                        </div>

                        <div class="profile-field">
                            <label for="profile-email">Email</label>
                            <input id="profile-email" type="email" name="email"
                                value="<?php echo e(old('email', $currentUser->email)); ?>" maxlength="255" required>
                        </div>

                        <div class="profile-field">
                            <label for="profile-photo">Foto profil (JPG, PNG, atau WEBP; maksimal 5 MB)</label>
                            <input id="profile-photo" type="file" name="foto_profil"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        </div>

                        <div class="profile-actions">
                            <button class="button" type="submit">Simpan</button>
                            <a class="button secondary" href="<?php echo e(route('dashboard')); ?>">Batal</a>
                        </div>
                    </form>

                    <?php if($currentUser->profile_photo_path): ?>
                        <form class="delete-photo-form" action="<?php echo e(route('profile.photo.destroy')); ?>" method="POST"
                            onsubmit="return confirm('Hapus foto profil?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="button danger small" type="submit">Hapus foto profil</button>
                        </form>
                    <?php endif; ?>
                </div>

            </div>

        </main>

    </div>

    <script>
        document.getElementById('profile-photo').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const profileCard = document.querySelector('.profile-card');
                let photoEl = profileCard.querySelector('.profile-photo');
                const avatarEl = profileCard.querySelector('.avatar');

                if (avatarEl) {
                    photoEl = document.createElement('img');
                    photoEl.className = 'profile-photo';
                    photoEl.alt = 'Pratinjau foto profil';
                    avatarEl.replaceWith(photoEl);
                }

                if (photoEl) {
                    photoEl.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>

</html><?php /**PATH C:\laragon\www\kost_athia\resources\views/profil.blade.php ENDPATH**/ ?>