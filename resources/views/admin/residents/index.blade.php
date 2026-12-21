<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penghuni - Kost Athia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-size: 14px; }
        a { color: inherit; text-decoration: none; }
        .topbar { display: flex; min-height: 70px; align-items: center; justify-content: space-between; padding: 0 6%; }
        .brand { font-size: 20px; font-weight: 700; }
        .top-actions, .actions, .row-actions { display: flex; align-items: center; gap: 8px; }
        .top-actions form, .row-actions form { margin: 0; }
        .page { width: min(1180px, 92%); margin: 34px auto; }
        .heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
        .eyebrow { margin: 0 0 7px; font-size: 11px; font-weight: 700; letter-spacing: .09em; }
        h1 { margin: 0; font-size: 28px; }
        .subtitle { margin: 8px 0 0; line-height: 1.5; }
        .button { display: inline-flex; min-height: 34px; align-items: center; justify-content: center; cursor: pointer; font: inherit; font-size: 12px; font-weight: 700; padding: 8px 11px; }
        .button.danger { background: #a65e50; color: #fff; }
        .alert { margin-bottom: 16px; border: 1px solid; padding: 12px 14px; }
        .alert.success { border-color: #c9cebf; background: #edf0e8; color: #4f5d43; }
        .alert.error { border-color: #e6c9bf; background: #f7ece8; color: #8d5146; }
        .panel { overflow: hidden; }
        .resident-list { margin: 0; padding: 0; list-style: none; }
        .resident-row { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 20px 22px; }
        .resident-row + .resident-row { border-top: 1px solid var(--athia-line, #e8e3d9); }
        .resident-profile { display: flex; min-width: 0; align-items: center; gap: 16px; }
        .resident-avatar { display: flex; width: 58px; height: 58px; flex: 0 0 58px; align-items: center; justify-content: center; overflow: hidden; border: 2px solid #e8e3d9; border-radius: 50%; background: #edf0e8; color: #4f5d43; font-size: 18px; font-weight: 700; object-fit: cover; }
        .resident-info { display: flex; min-width: 0; flex-direction: column; gap: 4px; }
        .resident-info strong { font-size: 16px; font-weight: 700; }
        .resident-info small, .resident-counts { color: var(--athia-muted, #77766d); font-size: 13px; }
        .resident-counts { margin-top: 3px; }
        .resident-side { display: flex; flex: 0 0 auto; flex-direction: column; align-items: flex-end; gap: 9px; }
        .resident-status { display: inline-flex; align-items: center; border-radius: 999px !important; background: #edf0e8; color: #4f5d43; font-size: 12px; font-weight: 700; padding: 6px 12px; white-space: nowrap; }
        .resident-status.pending, .resident-status.submitted { background: #f3eee4; color: #80643e; }
        .resident-status.rejected { background: #f7ece8; color: #925649; }
        .row-actions { gap: 6px; }
        .empty { padding: 36px 20px; line-height: 1.6; text-align: center; }
        .empty strong { display: block; margin-bottom: 6px; }
        .footer { padding: 15px; }
        .pagination { display: flex; justify-content: center; }
        @media (max-width: 760px) {
            .topbar { min-height: 60px; padding: 0 4%; }
            .page { width: 92%; margin: 24px auto; }
            .heading { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 24px; }
            .resident-row { align-items: flex-start; gap: 12px; padding: 16px; }
            .resident-profile { gap: 12px; }
            .resident-avatar { width: 48px; height: 48px; flex-basis: 48px; }
            .resident-info strong { font-size: 14px; }
            .resident-side { gap: 8px; }
            .row-actions { flex-direction: column; align-items: flex-end; }
        }
        @media (max-width: 480px) {
            .resident-row { flex-direction: column; }
            .resident-side { width: 100%; flex-direction: row; align-items: center; justify-content: space-between; padding-left: 60px; }
            .row-actions { flex-direction: row; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/athia-theme.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">Kost Athia</a>
        <nav class="top-actions" aria-label="Navigasi admin">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="button secondary" type="submit">Keluar</button>
            </form>
        </nav>
    </header>
    <main class="page">
        <div class="heading">
            <div>
                <p class="eyebrow">PENGELOLAAN / PENGHUNI</p>
                <h1>Data Penghuni</h1>
                <p class="subtitle">Kelola akun penghuni, status pembayaran, dan data akun.</p>
            </div>
            <div class="actions">
                <a class="button secondary" href="{{ route('admin.residents.create') }}">Tambah Penghuni</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error" role="alert">{{ $errors->first() }}</div>
        @endif

        @php
            $statusLabels = [
                'pending' => 'Belum membayar',
                'submitted' => 'Menunggu verifikasi',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
            ];
        @endphp
        <section class="panel">
            @if ($residents->isEmpty())
                <div class="empty">
                    <strong>Belum ada akun penghuni.</strong>
                    Tambahkan penghuni untuk mengelolanya di sini.
                </div>
            @else
                <ul class="resident-list">
                    @foreach ($residents as $resident)
                        <li class="resident-row">
                            <div class="resident-profile">
                                @if ($resident->profile_photo_path &&
                                    Storage::disk('public')->exists($resident->profile_photo_path))
                                    <img
                                        class="resident-avatar"
                                        src="{{ asset('storage/' . $resident->profile_photo_path) }}"
                                        alt="Foto {{ $resident->name }}"
                                    >
                                @else
                                    <div class="resident-avatar" aria-hidden="true">
                                        {{ strtoupper(substr($resident->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="resident-info">
                                    <strong>{{ $resident->name }}</strong>
                                    <small>{{ $resident->email }}</small>
                                    <span class="resident-counts">
                                        {{ $resident->bookings_count }} booking · {{ $resident->tagihans_count }} tagihan
                                    </span>
                                </div>
                            </div>

                            <div class="resident-side">
                                <span class="resident-status {{ $resident->payment_status }}">
                                    {{ $statusLabels[$resident->payment_status] ?? ucfirst($resident->payment_status) }}
                                </span>
                                <div class="row-actions">
                                    <!-- <a class="button secondary" href="{{ route('admin.residents.show', $resident) }}">Detail</a> -->
                                    <a class="button secondary" href="{{ route('admin.residents.edit', $resident) }}">Edit</a>
                                    <form action="{{ route('admin.residents.destroy', $resident) }}" method="POST" class="form-delete-resident">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                @if ($residents->hasPages())
                    <div class="footer">{{ $residents->links() }}</div>
                @endif
            @endif
        </section>
        <p class="subtitle">Menghapus penghuni juga menghapus data booking, tagihan, dan keluhan. Kamar yang tidak lagi memiliki booking aktif akan tersedia kembali.</p>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.form-delete-resident').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Konfirmasi Hapus',
                    text: 'Akun dan data terkait akan dihapus. Kamar yang tidak digunakan penghuni lain akan tersedia kembali.',
                    showCancelButton: true,
                    confirmButtonText: 'Iya',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#a65e50',
                    cancelButtonColor: '#77766d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>
</html>