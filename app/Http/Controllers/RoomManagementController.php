<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomManagementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.rooms.index', [
            'rooms' => Room::query()
                ->with('activeBookings:id,room_id,status')
                ->withCount('bookings')
                ->orderBy('kode_kamar')
                ->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.rooms.form', ['room' => new Room]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $this->validatedRoom($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('room-fotos', 'public');
        }

        Room::create($data);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Request $request, Room $room): View
    {
        $this->authorizeAdmin($request);

        return view('admin.rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $this->validatedRoom($request, $room);

        if ($request->hasFile('foto')) {
            if ($room->foto && Storage::disk('public')->exists($room->foto)) {
                Storage::disk('public')->delete($room->foto);
            }

            $data['foto'] = $request->file('foto')->store('room-fotos', 'public');
        }

        $room->update($data);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Request $request, Room $room): RedirectResponse
    {
        $this->authorizeAdmin($request);

        if ($room->kode_kamar === 'VIP') {
            return redirect()
                ->route('admin.rooms.index')
                ->with('error', 'Kamar VIP adalah kamar utama yang terhubung ke halaman detail khusus dan tidak dapat dihapus.');
        }

        if ($room->bookings()->exists()) {
            return redirect()
                ->route('admin.rooms.index')
                ->with('error', 'Kamar tidak dapat dihapus karena masih memiliki data booking. Hapus atau selesaikan booking sesuai aturan bisnis terlebih dahulu.');
        }

        if ($room->foto && Storage::disk('public')->exists($room->foto)) {
            Storage::disk('public')->delete($room->foto);
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403);
    }

    private function validatedRoom(Request $request, ?Room $room = null): array
    {
        $codeRules = [
            'required',
            'string',
            'max:255',
            Rule::unique('rooms', 'kode_kamar')->ignore($room?->id),
        ];

        if ($room?->kode_kamar === 'VIP') {
            $codeRules[] = Rule::in(['VIP']);
        }

        return $request->validate([
            'kode_kamar' => $codeRules,
            'nama' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['tersedia', 'terisi', 'belum_dikonfirmasi'])],
            'foto' => [
                $room?->exists ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'foto.required' => 'Foto kamar wajib diunggah saat menambahkan kamar baru.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);
    }
}