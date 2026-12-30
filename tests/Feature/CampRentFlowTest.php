<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CampRentFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $catTenda;
    private Category $catTas;
    private Category $catTidur;
    private Category $catPenerangan;
    private Item $carrier;
    private Item $matras;
    private Item $tenda;
    private Item $lampuTenda;
    private Item $stokHabis;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@camprent.test',
            'password' => Hash::make('password'),
        ]);

        $this->catTenda = Category::create(['nama' => 'Tenda']);
        $this->catTas = Category::create(['nama' => 'Tas']);
        $this->catTidur = Category::create(['nama' => 'Perlengkapan Tidur']);
        $this->catPenerangan = Category::create(['nama' => 'Penerangan']);

        $this->tenda = Item::create([
            'category_id' => $this->catTenda->id,
            'nama' => 'Tenda kap 4-5 orang (Tendaki/Java)',
            'deskripsi' => 'Tenda dome kapasitas 4-5 orang.',
            'harga' => 40000,
            'stok' => 5,
        ]);

        $this->carrier = Item::create([
            'category_id' => $this->catTas->id,
            'nama' => 'Carrier 60L',
            'deskripsi' => 'Tas gunung kapasitas 60 liter.',
            'harga' => 18000,
            'stok' => 5,
        ]);

        $this->matras = Item::create([
            'category_id' => $this->catTidur->id,
            'nama' => 'Matras',
            'deskripsi' => 'Alas tidur di dalam tenda.',
            'harga' => 3000,
            'stok' => 12,
        ]);

        $this->lampuTenda = Item::create([
            'category_id' => $this->catPenerangan->id,
            'nama' => 'Lampu tenda (tanpa baterai)',
            'deskripsi' => 'Lampu gantung untuk tenda.',
            'harga' => 3000,
            'stok' => 8,
        ]);

        $this->stokHabis = Item::create([
            'category_id' => $this->catTenda->id,
            'nama' => 'Tenda Prisma Habis',
            'deskripsi' => 'Stok sedang kosong.',
            'harga' => 35000,
            'stok' => 0,
        ]);
    }

    public function test_katalog_pencarian_dan_filter_kategori_bekerja_akurat(): void
    {
        // Halaman utama & detail barang
        $this->get('/')->assertOk()->assertSee('Carrier 60L')->assertSee('Habis');
        $this->get(route('items.show', $this->carrier))->assertOk()->assertSee('Carrier 60L');

        // Cari "tas" (nama kategori persis) -> hanya barang kategori Tas
        $this->get('/?cari=tas')
            ->assertOk()
            ->assertSee('Carrier 60L')
            ->assertDontSee('Tenda kap 4-5 orang')
            ->assertDontSee('Lampu tenda');

        // Cari "tenda" (nama kategori persis) -> hanya kategori Tenda, tidak muncul Matras & Lampu tenda
        $this->get('/?cari=tenda')
            ->assertOk()
            ->assertSee('Tenda kap 4-5 orang')
            ->assertDontSee('Matras')
            ->assertDontSee('Lampu tenda');

        // Cari nama barang spesifik -> hanya barang itu
        $this->get('/?cari=Matras')
            ->assertOk()
            ->assertSee('Matras')
            ->assertDontSee('Carrier 60L');

        // Filter kategori
        $this->get('/?kategori=' . $this->catPenerangan->id)
            ->assertOk()
            ->assertSee('Lampu tenda')
            ->assertDontSee('Carrier 60L');
    }

    public function test_keranjang_ajax_dan_validasi_stok(): void
    {
        // Barang stok 0 ditolak
        $this->postJson(route('cart.add', $this->stokHabis), ['jumlah' => 1])
            ->assertStatus(422);

        // Tambah Carrier 2x -> jumlah akumulasi jadi 2
        $this->postJson(route('cart.add', $this->carrier), ['jumlah' => 1])
            ->assertOk()
            ->assertJson(['cart_count' => 1]);

        $this->postJson(route('cart.add', $this->carrier), ['jumlah' => 1])
            ->assertOk()
            ->assertJson(['cart_count' => 2]);

        // Tambah melebihi stok (stok 5, sudah ada 2, minta +4) -> ditolak
        $this->postJson(route('cart.add', $this->carrier), ['jumlah' => 4])
            ->assertStatus(422);

        // Update stepper JSON ke 3 -> subtotal 54.000
        $this->patchJson(route('cart.update', $this->carrier), ['jumlah' => 3])
            ->assertOk()
            ->assertJson([
                'jumlah' => 3,
                'subtotal_per_hari' => 54000,
                'total_unit' => 3,
                'total_per_hari' => 54000,
            ]);

        // Hapus dari keranjang
        $this->delete(route('cart.remove', $this->carrier))
            ->assertRedirect(route('cart.index'));
        $this->assertEmpty(session('cart'));
    }

    public function test_booking_rumus_harga_validasi_tanggal_kode_unik_dan_pengurangan_stok(): void
    {
        $today = now()->toDateString();

        // Validasi tanggal: sebelum hari ini & lebih dari 14 hari ditolak
        $this->withSession([
            'cart' => [$this->carrier->id => ['item_id' => $this->carrier->id, 'jumlah' => 1]],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Budi',
            'no_whatsapp' => '081234567890',
            'jenis_jaminan' => 'KTP',
            'tanggal_ambil' => now()->subDay()->toDateString(),
            'tanggal_kembali' => $today,
        ])->assertSessionHasErrors('tanggal_ambil');

        $this->withSession([
            'cart' => [$this->carrier->id => ['item_id' => $this->carrier->id, 'jumlah' => 1]],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Budi',
            'no_whatsapp' => '081234567890',
            'jenis_jaminan' => 'KTP',
            'tanggal_ambil' => $today,
            'tanggal_kembali' => now()->addDays(15)->toDateString(),
        ])->assertSessionHasErrors('tanggal_kembali');

        // Contoh hitungan per hari: Carrier Rp18.000 x 2 + Matras Rp3.000 x 3 = Rp45.000/hari
        // Selisih 2 hari -> 2 hari = Rp90.000
        $response = $this->withSession([
            'cart' => [
                $this->carrier->id => ['item_id' => $this->carrier->id, 'jumlah' => 2],
                $this->matras->id => ['item_id' => $this->matras->id, 'jumlah' => 3],
            ],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Budi Santoso',
            'no_whatsapp' => '081234567890',
            'jenis_jaminan' => 'KTP',
            'tanggal_ambil' => $today,
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
        ]);

        $booking1 = Booking::firstOrFail();
        $expectedPrefix = 'CMP-' . now()->format('Ymd') . '-';

        $response->assertRedirect(route('booking.success', $booking1->kode_booking));
        $this->assertSame($expectedPrefix . '001', $booking1->kode_booking);
        $this->assertEquals(2.0, $booking1->lama_sewa);
        $this->assertSame(90000, $booking1->total_harga);
        $this->assertSame('dipesan', $booking1->status);
        $this->assertSame(3, $this->carrier->fresh()->stok); // 5 - 2
        $this->assertSame(9, $this->matras->fresh()->stok);  // 12 - 3
        $this->assertEmpty(session('cart'));

        // Halaman sukses tampil
        $this->get(route('booking.success', $booking1->kode_booking))
            ->assertOk()
            ->assertSee($booking1->kode_booking)
            ->assertSee('Tunjukkan kode ini ke kasir');

        // Booking kedua di hari sama -> nomor urut 002, selisih 3 hari -> 3 hari = Rp135.000
        $this->withSession([
            'cart' => [
                $this->carrier->id => ['item_id' => $this->carrier->id, 'jumlah' => 2],
                $this->matras->id => ['item_id' => $this->matras->id, 'jumlah' => 3],
            ],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Siti Aminah',
            'no_whatsapp' => '089876543210',
            'jenis_jaminan' => 'KTM',
            'tanggal_ambil' => $today,
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
        ]);

        $booking2 = Booking::orderByDesc('id')->firstOrFail();
        $this->assertSame($expectedPrefix . '002', $booking2->kode_booking);
        $this->assertEquals(3.0, $booking2->lama_sewa);
        $this->assertSame(135000, $booking2->total_harga);
        $this->assertSame(1, $this->carrier->fresh()->stok); // 3 - 2

        // Stok tidak cukup saat Simpan Booking (tinggal 1, minta 2) -> ditolak & stok tetap 1
        $this->withSession([
            'cart' => [$this->carrier->id => ['item_id' => $this->carrier->id, 'jumlah' => 2]],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Andi',
            'no_whatsapp' => '081111111111',
            'jenis_jaminan' => 'SIM',
            'tanggal_ambil' => $today,
            'tanggal_kembali' => now()->addDay()->toDateString(),
        ])->assertSessionHas('error', 'Carrier 60L tinggal 1.');

        $this->assertSame(1, $this->carrier->fresh()->stok);
    }

    public function test_proteksi_admin_login_transisi_status_stok_dan_tolak_hapus(): void
    {
        // Guest tidak bisa akses /admin dan tidak ada /register
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/bookings')->assertRedirect('/login');
        $this->get('/admin/items')->assertRedirect('/login');
        $this->get('/admin/categories')->assertRedirect('/login');
        $this->get('/register')->assertNotFound();

        // Buat 1 booking dulu (Tenda stok 5 -> 3)
        $this->withSession([
            'cart' => [$this->tenda->id => ['item_id' => $this->tenda->id, 'jumlah' => 2]],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Raka',
            'no_whatsapp' => '081299998888',
            'jenis_jaminan' => 'SIM',
            'tanggal_ambil' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
        ]);

        $booking = Booking::firstOrFail();
        $this->assertSame(3, $this->tenda->fresh()->stok);

        // Login admin (redirect()->intended kembali ke /admin/categories yang terakhir diminta)
        $this->post('/login', [
            'email' => 'admin@camprent.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.categories.index'));

        $this->get('/admin')->assertOk();

        // Hapus barang & kategori yang dipakai di booking_items harus ditolak
        $this->delete(route('admin.items.destroy', $this->tenda))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('items', ['id' => $this->tenda->id]);

        $this->delete(route('admin.categories.destroy', $this->catTenda))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $this->catTenda->id]);

        // Transisi ilegal: dipesan -> selesai (harus lewat diambil) -> ditolak
        $this->patch(route('admin.bookings.update-status', $booking), ['status' => 'selesai'])
            ->assertSessionHasErrors('status');
        $this->assertSame('dipesan', $booking->fresh()->status);

        // Transisi valid: dipesan -> diambil (stok tetap 3)
        $this->patch(route('admin.bookings.update-status', $booking), ['status' => 'diambil'])
            ->assertRedirect(route('admin.bookings.show', $booking));
        $this->assertSame('diambil', $booking->fresh()->status);
        $this->assertSame(3, $this->tenda->fresh()->stok);

        // Transisi ilegal: diambil -> dibatalkan -> ditolak
        $this->patch(route('admin.bookings.update-status', $booking), ['status' => 'dibatalkan'])
            ->assertSessionHasErrors('status');

        // Transisi valid: diambil -> selesai (stok kembali ke 5)
        $this->patch(route('admin.bookings.update-status', $booking), ['status' => 'selesai'])
            ->assertRedirect(route('admin.bookings.show', $booking));
        $this->assertSame('selesai', $booking->fresh()->status);
        $this->assertSame(5, $this->tenda->fresh()->stok);

        // Final: selesai tidak bisa diubah lagi (stok tetap 5, tidak dobel)
        $this->patch(route('admin.bookings.update-status', $booking), ['status' => 'dibatalkan'])
            ->assertSessionHasErrors('status');
        $this->assertSame(5, $this->tenda->fresh()->stok);

        // Booking baru lalu dipesan -> dibatalkan (stok berkurang lalu kembali lagi)
        $this->withSession([
            'cart' => [$this->tenda->id => ['item_id' => $this->tenda->id, 'jumlah' => 1]],
        ])->post(route('booking.store'), [
            'nama_pelanggan' => 'Dina',
            'no_whatsapp' => '081377776666',
            'jenis_jaminan' => 'Kartu Pelajar',
            'tanggal_ambil' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
        ]);

        $bookingBatal = Booking::orderByDesc('id')->firstOrFail();
        $this->assertSame(4, $this->tenda->fresh()->stok);

        $this->patch(route('admin.bookings.update-status', $bookingBatal), ['status' => 'dibatalkan'])
            ->assertRedirect(route('admin.bookings.show', $bookingBatal));
        $this->assertSame('dibatalkan', $bookingBatal->fresh()->status);
        $this->assertSame(5, $this->tenda->fresh()->stok);

        // Logout -> kembali terblokir dari /admin
        $this->post('/logout')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }
}
