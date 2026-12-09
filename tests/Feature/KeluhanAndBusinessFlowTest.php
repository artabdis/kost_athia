<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Keluhan;
use App\Models\Room;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KeluhanAndBusinessFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_keluhan_or_admin_keluhan_routes(): void
    {
        $this->get(route('keluhan.index'))->assertRedirect(route('login'));
        $this->post(route('keluhan.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.keluhan.index'))->assertRedirect(route('login'));
    }

    public function test_unapproved_resident_is_redirected_from_keluhan_to_payment(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('keluhan.index'))
            ->assertRedirect(route('payment.show'));

        $this->post(route('keluhan.store'), [
            'isi_keluhan' => 'AC kurang dingin',
        ])->assertRedirect(route('payment.show'));

        $this->assertDatabaseCount('keluhans', 0);
    }

    public function test_approved_resident_can_submit_keluhan_without_photo_and_admin_can_respond(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $resident = User::factory()->create(['role' => 'user']);
        $resident->forceFill(['payment_status' => 'approved'])->save();

        $this->actingAs($resident)
            ->post(route('keluhan.store'), [
                'isi_keluhan' => 'Lampu koridor redup.',
            ])
            ->assertRedirect(route('keluhan.index'))
            ->assertSessionHas('success');

        $keluhan = Keluhan::query()->firstOrFail();
        $this->assertSame('menunggu', $keluhan->status);
        $this->assertNull($keluhan->foto);

        $this->actingAs($admin)
            ->put(route('admin.keluhan.update', $keluhan), [
                'status' => 'selesai',
                'tanggapan' => 'Lampu sudah diganti.',
            ])
            ->assertRedirect(route('admin.keluhan.index'));

        $this->assertDatabaseHas('keluhans', [
            'id' => $keluhan->id,
            'status' => 'selesai',
            'tanggapan' => 'Lampu sudah diganti.',
        ]);
    }

    public function test_approving_initial_tagihan_marks_room_occupied_and_admin_can_end_booking(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $resident = User::factory()->create(['role' => 'user']);
        $room = Room::create([
            'kode_kamar' => 'C09',
            'nama' => 'Kamar C09',
            'lokasi' => 'Lantai 2',
            'harga' => 1100000,
            'status' => 'tersedia',
        ]);
        $booking = Booking::create([
            'user_id' => $resident->id,
            'room_id' => $room->id,
            'status' => 'pending',
        ]);
        $bill = Tagihan::create([
            'user_id' => $resident->id,
            'room_id' => $room->id,
            'jenis_pembayaran' => 'Sewa Kamar',
            'periode' => 'Desember 2026',
            'nominal' => $room->harga,
            'jatuh_tempo' => '2026-12-10',
            'status' => 'menunggu_verifikasi',
            'bukti_pembayaran' => 'tagihan-proofs/c09.png',
        ]);
        Storage::disk('local')->put($bill->bukti_pembayaran, 'proof');

        $this->actingAs($admin)
            ->post(route('admin.tagihan.verify', $bill), ['status' => 'lunas'])
            ->assertRedirect(route('dashboard'));

        $this->assertSame('terisi', $room->fresh()->status);
        $this->assertSame('approved', $booking->fresh()->status);

        $this->actingAs($resident)
            ->get(route('tagihan.show', $bill))
            ->assertOk()
            ->assertSee($bill->fresh()->tanggal_bayar->format('d F Y, H:i'))
            ->assertDontSee('------');

        $this->actingAs($admin)
            ->post(route('admin.residents.bookings.end', [$resident, $booking]))
            ->assertRedirect(route('admin.residents.show', $resident));

        $this->assertSame('selesai', $booking->fresh()->status);
        $this->assertSame('tersedia', $room->fresh()->status);
    }

    public function test_kamar_page_renders_new_rooms_outside_b02_card(): void
    {
        Room::create([
            'kode_kamar' => 'D01',
            'nama' => 'Kamar D01 Baru',
            'lokasi' => 'Lantai 3',
            'harga' => 950000,
            'status' => 'tersedia',
        ]);

        $html = $this->get(route('kamar'))->assertOk()->getContent();

        $b02HeadingPos = strpos($html, 'Kamar B02');
        $d01HeadingPos = strpos($html, 'Kamar D01 Baru');
        $this->assertNotFalse($b02HeadingPos);
        $this->assertNotFalse($d01HeadingPos);
        $this->assertGreaterThan($b02HeadingPos, $d01HeadingPos);
    }
}
