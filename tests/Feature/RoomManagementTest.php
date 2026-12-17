<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoomManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_room_without_bookings(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->post(route('admin.rooms.store'), [
                'kode_kamar' => 'C01',
                'nama' => 'Kamar C01',
                'lokasi' => 'Lantai 3',
                'harga' => 1250000,
                'status' => 'tersedia',
                'foto' => UploadedFile::fake()->image('room.jpg'),
            ])
            ->assertRedirect(route('admin.rooms.index'));

        $room = Room::query()->where('kode_kamar', 'C01')->firstOrFail();

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'harga' => 1250000,
        ]);

        $this->put(route('admin.rooms.update', $room), [
            'kode_kamar' => 'C01',
            'nama' => 'Kamar C01 Diperbarui',
            'lokasi' => 'Lantai 3 Barat',
            'harga' => 1300000,
            'status' => 'terisi',
        ])->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'kode_kamar' => 'C01',
            'nama' => 'Kamar C01 Diperbarui',
            'lokasi' => 'Lantai 3 Barat',
            'harga' => 1300000,
            'status' => 'terisi',
        ]);

        $this->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_room_management_is_restricted_to_admins(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.rooms.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.rooms.store'), [
                'kode_kamar' => 'C01',
                'nama' => 'Kamar C01',
                'lokasi' => 'Lantai 3',
                'harga' => 1000000,
                'status' => 'tersedia',
            ])
            ->assertForbidden();
    }

    public function test_create_and_update_validate_unique_codes_and_nonnegative_prices(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $room = Room::create([
            'kode_kamar' => 'C01',
            'nama' => 'Kamar C01',
            'lokasi' => 'Lantai 3',
            'harga' => 1000000,
            'status' => 'tersedia',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.rooms.create'))
            ->post(route('admin.rooms.store'), [
                'kode_kamar' => 'C01',
                'nama' => 'Kamar Duplikat',
                'lokasi' => 'Lantai 3',
                'harga' => 1000000,
                'status' => 'tersedia',
                'foto' => UploadedFile::fake()->image('duplicate.jpg'),
            ])
            ->assertSessionHasErrors('kode_kamar');

        $this->from(route('admin.rooms.create'))
            ->post(route('admin.rooms.store'), [
                'kode_kamar' => 'C02',
                'nama' => 'Kamar C02',
                'lokasi' => 'Lantai 3',
                'harga' => -1,
                'status' => 'tersedia',
                'foto' => UploadedFile::fake()->image('negative-price.jpg'),
            ])
            ->assertSessionHasErrors('harga');

        $this->put(route('admin.rooms.update', $room), [
            'kode_kamar' => 'C01',
            'nama' => 'Kamar C01',
            'lokasi' => 'Lantai 3',
            'harga' => 1000000,
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseCount('rooms', 5);
    }

    public function test_room_with_any_booking_cannot_be_deleted(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $user = User::factory()->create();
        $room = Room::create([
            'kode_kamar' => 'C01',
            'nama' => 'Kamar C01',
            'lokasi' => 'Lantai 3',
            'harga' => 1000000,
            'status' => 'tersedia',
        ]);
        $booking = Booking::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect(route('admin.rooms.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_vip_is_reserved_and_cannot_be_deleted_or_renamed(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $vip = Room::query()->where('kode_kamar', 'VIP')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.rooms.update', $vip), [
                'kode_kamar' => 'VIP-UTAMA',
                'nama' => $vip->nama,
                'lokasi' => $vip->lokasi,
                'harga' => $vip->harga,
                'status' => $vip->status,
            ])
            ->assertSessionHasErrors('kode_kamar');

        $this->delete(route('admin.rooms.destroy', $vip))
            ->assertRedirect(route('admin.rooms.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rooms', ['id' => $vip->id, 'kode_kamar' => 'VIP']);
    }

    public function test_vip_page_uses_the_vip_room_record_and_booking_targets_that_room(): void
    {
        $vip = Room::query()->where('kode_kamar', 'VIP')->firstOrFail();
        Room::create([
            'kode_kamar' => 'A03',
            'nama' => 'Kamar A03 Reguler',
            'lokasi' => 'Lantai 1',
            'harga' => 750000,
            'status' => 'tersedia',
        ]);

        $this->get(route('kamar.vip'))
            ->assertOk()
            ->assertSee('Rp1.500.000')
            ->assertSee('Lantai Utama (Akses Eksklusif)');

        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post(route('kamar.vip.booking'))
            ->assertRedirect(route('payment.show'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'room_id' => $vip->id,
            'status' => 'pending',
        ]);
    }

    public function test_room_detail_pages_use_uploaded_photos_when_the_file_exists(): void
    {
        Storage::fake('public');
        $photoPath = 'room-fotos/audit-room.jpg';
        Storage::disk('public')->put($photoPath, 'image');

        $room = Room::create([
            'kode_kamar' => 'AUDIT-01',
            'nama' => 'Kamar Audit',
            'lokasi' => 'Lantai Uji',
            'harga' => 850000,
            'status' => 'tersedia',
            'foto' => $photoPath,
        ]);

        $this->get(route('kamar.detail', $room))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath));

        $vip = Room::query()->where('kode_kamar', 'VIP')->firstOrFail();
        $vip->update(['foto' => $photoPath]);

        $this->get(route('kamar.vip'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath));
    }

    public function test_admin_can_view_paginated_room_list(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        foreach (range(1, 16) as $number) {
            Room::create([
                'kode_kamar' => sprintf('P%02d', $number),
                'nama' => sprintf('Kamar P%02d', $number),
                'lokasi' => 'Lantai 1',
                'harga' => 1000000,
                'status' => 'tersedia',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.rooms.index'))
            ->assertOk()
            ->assertSee('Data Kamar')
            ->assertSee('Tambah Kamar');
    }
}
