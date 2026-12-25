<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin default (login kasir/admin)
        User::updateOrCreate(
            ['email' => 'admin@camprent.test'],
            [
                'name' => 'Admin Camp Rent',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Kategori & Barang sesuai PRD.md Bagian 12
        $catalog = [
            'Tenda' => [
                ['nama' => 'Tenda kap 6-7 orang (Great Outdoor)', 'harga' => 60000, 'stok' => 3, 'foto' => 'items/tenda.jpg', 'deskripsi' => 'Tenda dome kapasitas besar 6-7 orang, cocok untuk rombongan atau keluarga.'],
                ['nama' => 'Tenda kap 4-5 orang (Tendaki/Java)', 'harga' => 40000, 'stok' => 5, 'foto' => 'items/tenda.jpg', 'deskripsi' => 'Tenda dome kapasitas 4-5 orang yang kokoh dan praktis untuk camping grup.'],
                ['nama' => 'Tenda kap 2 orang single layer', 'harga' => 20000, 'stok' => 6, 'foto' => 'items/tenda.jpg', 'deskripsi' => 'Tenda ringan kapasitas 2 orang single layer, mudah dipasang untuk camping santai.'],
                ['nama' => 'Tenda kap 2 orang double layer', 'harga' => 32000, 'stok' => 4, 'foto' => 'items/tenda.jpg', 'deskripsi' => 'Tenda kapasitas 2 orang double layer dengan perlindungan ekstra dari hujan dan angin.'],
                ['nama' => 'Tenda prisma kap 8-10 orang', 'harga' => 35000, 'stok' => 2, 'foto' => 'items/tenda.jpg', 'deskripsi' => 'Tenda model prisma berkapasitas 8-10 orang untuk kegiatan kelompok atau makrab.'],
                ['nama' => 'Flysheet 3x3 m', 'harga' => 6000, 'stok' => 5, 'foto' => 'items/flysheet.jpg', 'deskripsi' => 'Flysheet ukuran 3x3 meter sebagai pelindung tambahan dari hujan atau terik matahari.'],
            ],
            'Tas' => [
                ['nama' => 'Carrier 60L', 'harga' => 18000, 'stok' => 5, 'foto' => 'items/carrier.jpg', 'deskripsi' => 'Tas gunung carrier kapasitas 60 liter dengan backsystem nyaman untuk pendakian 2-3 hari.'],
                ['nama' => 'Carrier Rei 70L-85L', 'harga' => 24000, 'stok' => 4, 'foto' => 'items/carrier.jpg', 'deskripsi' => 'Tas carrier berkapasitas besar 70L-85L untuk perjalanan panjang atau membawa logistik grup.'],
                ['nama' => 'Daypack 20-35L', 'harga' => 16000, 'stok' => 4, 'foto' => 'items/daypack.jpg', 'deskripsi' => 'Tas daypack ringkas kapasitas 20-35 liter untuk summit attack atau tektok harian.'],
                ['nama' => 'Raincover', 'harga' => 3000, 'stok' => 6, 'foto' => 'items/daypack.jpg', 'deskripsi' => 'Pelindung tas tahan air agar barang bawaan tetap kering saat hujan.'],
            ],
            'Perlengkapan Tidur' => [
                ['nama' => 'Sleeping bag polar standar', 'harga' => 5000, 'stok' => 10, 'foto' => 'items/sleeping-bag.jpg', 'deskripsi' => 'Sleeping bag bahan polar hangat untuk menjaga suhu tubuh saat bermalam di alam terbuka.'],
                ['nama' => 'Matras', 'harga' => 3000, 'stok' => 12, 'foto' => 'items/matras.jpg', 'deskripsi' => 'Matras gulung sebagai alas tidur di dalam tenda agar tidak dingin dan lembap.'],
                ['nama' => 'Hammock', 'harga' => 6000, 'stok' => 5, 'foto' => 'items/flysheet.jpg', 'deskripsi' => 'Hammock kuat dan ringan untuk bersantai di area camping berpohon.'],
            ],
            'Alat Masak' => [
                ['nama' => 'Cookingset DS200', 'harga' => 5000, 'stok' => 6, 'foto' => 'items/cookingset.jpg', 'deskripsi' => 'Set peralatan masak nesting DS200 ringkas berisi panci dan wajan untuk 2-3 orang.'],
                ['nama' => 'Kompor mini', 'harga' => 8000, 'stok' => 6, 'foto' => 'items/kompor-mini.jpg', 'deskripsi' => 'Kompor portable lipat berukuran mini, praktis dibawa dan mudah digunakan.'],
            ],
            'Penerangan' => [
                ['nama' => 'Headlamp (tanpa baterai)', 'harga' => 3000, 'stok' => 8, 'foto' => 'items/headlamp.jpg', 'deskripsi' => 'Senter kepala praktis untuk perjalanan malam atau aktivitas di camp (belum termasuk baterai).'],
                ['nama' => 'Lampu tenda (tanpa baterai)', 'harga' => 3000, 'stok' => 8, 'foto' => 'items/lampu-tenda.jpg', 'deskripsi' => 'Lampu gantung untuk menerangi bagian dalam tenda di malam hari (belum termasuk baterai).'],
            ],
            'Pakaian' => [
                ['nama' => 'Jaket polar', 'harga' => 14000, 'stok' => 6, 'foto' => 'items/jaket-polar.jpg', 'deskripsi' => 'Jaket bahan polar hangat untuk menghadapi udara dingin di dataran tinggi.'],
            ],
            'Perlengkapan Lain' => [
                ['nama' => 'Trekking pole (set)', 'harga' => 12000, 'stok' => 6, 'foto' => 'items/trekking-pole.jpg', 'deskripsi' => 'Sepasang tongkat bantu pendakian untuk menjaga keseimbangan dan mengurangi beban lutut.'],
                ['nama' => 'Kursi lipat mini', 'harga' => 8000, 'stok' => 6, 'foto' => 'items/kursi-lipat.jpg', 'deskripsi' => 'Kursi lipat portable ringan dan kokoh untuk bersantai di area camp.'],
                ['nama' => 'Powerbank 10.000 mAh', 'harga' => 15000, 'stok' => 3, 'foto' => 'items/powerbank.jpg', 'deskripsi' => 'Powerbank kapasitas 10.000 mAh untuk cadangan daya ponsel selama berkemah.'],
            ],
        ];

        foreach ($catalog as $categoryName => $items) {
            $category = Category::firstOrCreate(['nama' => $categoryName]);

            foreach ($items as $itemData) {
                Item::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'nama' => $itemData['nama'],
                    ],
                    [
                        'deskripsi' => $itemData['deskripsi'],
                        'harga' => $itemData['harga'],
                        'stok' => $itemData['stok'],
                        'foto' => $itemData['foto'],
                    ]
                );
            }
        }
    }
}
