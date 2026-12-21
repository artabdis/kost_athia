<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeluhanController extends Controller
{
    // PENGHUNI - LIHAT KELUHAN
    public function index()
    {
        $user = Auth::user();
        abort_unless($user->role === 'user', 403);

        if (! $user->isApprovedResident()) {
            return redirect()
                ->route('payment.show')
                ->with('info', 'Silakan selesaikan pembayaran sebelum mengakses keluhan.');
        }

        $keluhans = Keluhan::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('keluhan', compact('keluhans'));
    }

    // PENGHUNI - KIRIM KELUHAN
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->role === 'user', 403);

        if (! $user->isApprovedResident()) {
            return redirect()
                ->route('payment.show')
                ->with('info', 'Silakan selesaikan pembayaran sebelum mengirim keluhan.');
        }

        $validated = $request->validate([
            'isi_keluhan' => [
                'required',
                'string',
                'max:2000',
            ],

            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'isi_keluhan.required' => 'Deskripsi keluhan wajib diisi.',
            'isi_keluhan.max' => 'Deskripsi keluhan maksimal 2000 karakter.',
            'foto.required' => 'Foto keluhan wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $fotoPath = $request->file('foto')->store('keluhan-fotos', 'public');

        Keluhan::create([
            'user_id' => $user->id,
            'isi_keluhan' => $validated['isi_keluhan'],
            'foto' => $fotoPath,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('keluhan.index')
            ->with('success', 'Keluhan berhasil dikirim dan menunggu tindakan admin.');
    }

    // ADMIN - LIHAT SEMUA KELUHAN
    public function adminIndex()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $keluhans = Keluhan::query()
            ->with('user')
            ->latest()
            ->get();

        return view('keluhan', compact('keluhans'));
    }

    // ADMIN - UPDATE KELUHAN
    public function update(Request $request, Keluhan $keluhan): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        if ($keluhan->status === 'selesai') {
            return redirect()
                ->route('admin.keluhan.index')
                ->withErrors([
                    'status' => 'Keluhan yang sudah selesai tidak dapat diubah kembali.',
                ]);
        }

        // Tentukan status tujuan yang diperbolehkan berdasarkan status saat ini
        $allowedStatuses = $keluhan->status === 'diproses'
            ? ['diproses', 'selesai']
            : ['menunggu', 'diproses', 'selesai'];

        $validated = $request->validate([
            'status' => [
                'required',
                'in:' . implode(',', $allowedStatuses),
            ],

            'tanggapan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'status.in' => 'Status keluhan tidak dapat dikembalikan ke tahap sebelumnya.',
        ]);

        $result = DB::transaction(function () use ($keluhan, $validated): string {
            $lockedKeluhan = Keluhan::query()
                ->lockForUpdate()
                ->findOrFail($keluhan->id);

            if ($lockedKeluhan->status === 'selesai') {
                return 'locked_selesai';
            }

            if ($lockedKeluhan->status === 'diproses' && $validated['status'] === 'menunggu') {
                return 'locked_diproses';
            }

            $lockedKeluhan->update([
                'status' => $validated['status'],
                'tanggapan' => $validated['tanggapan'] ?? null,
            ]);

            return 'ok';
        });

        if ($result === 'locked_selesai') {
            return redirect()
                ->route('admin.keluhan.index')
                ->withErrors([
                    'status' => 'Keluhan yang sudah selesai tidak dapat diubah kembali.',
                ]);
        }

        if ($result === 'locked_diproses') {
            return redirect()
                ->route('admin.keluhan.index')
                ->withErrors([
                    'status' => 'Keluhan yang sudah diproses tidak dapat dikembalikan ke Menunggu.',
                ]);
        }

        return redirect()
            ->route('admin.keluhan.index')
            ->with('success', 'Keluhan berhasil diperbarui.');
    }
}