<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // --- 5 produk awal ---
            [
                'name' => "Sofa Tamu 3 Dudukan 'Kirana'",
                'umkm_name' => 'Griya Mebel Jepara',
                'whatsapp_number' => '6281234567890',
                'price' => 4850000,
                'dimensions' => '221 x 96 x 95 cm',
                'description' => 'Sofa tamu tiga dudukan rangka kayu mahoni dengan bantalan kain tebal. Cocok untuk ruang keluarga dan tamu.',
                'thumbnail_path' => 'thumbnails/sofa.jpg',
                'model_glb_path' => 'models/sofa-3-dudukan.glb',
            ],
            [
                'name' => "Meja Makan Jati 'Larawati'",
                'umkm_name' => 'Mebel Laras Solo',
                'whatsapp_number' => '6281345678901',
                'price' => 3250000,
                'dimensions' => '180 x 90 x 75 cm',
                'description' => 'Meja makan kayu jati untuk enam orang dengan finishing natural. Kuat dan mudah dibersihkan.',
                'thumbnail_path' => 'thumbnails/meja-makan.jpg',
                'model_glb_path' => 'models/meja-makan.glb',
            ],
            [
                'name' => "Kursi Goyang Kayu 'Sindoro'",
                'umkm_name' => 'Kerajinan Sindoro Magelang',
                'whatsapp_number' => '6281456789012',
                'price' => 875000,
                'dimensions' => '63 x 96 x 111 cm',
                'description' => 'Kursi goyang kayu solid dengan dudukan anyaman, nyaman untuk bersantai di teras atau ruang baca.',
                'thumbnail_path' => 'thumbnails/kursi-goyang.jpg',
                'model_glb_path' => 'models/kursi-goyang.glb',
            ],
            [
                'name' => "Kursi Kafe Bentwood 'Arus'",
                'umkm_name' => 'Kayu Arus Cirebon',
                'whatsapp_number' => '6281567890123',
                'price' => 425000,
                'dimensions' => '48 x 50 x 97 cm',
                'description' => 'Kursi kafe bentwood dengan dudukan anyaman rotan, ringan namun kokoh untuk kafe dan ruang makan.',
                'thumbnail_path' => 'thumbnails/kursi-cafe.jpg',
                'model_glb_path' => 'models/kursi-cafe-bentwood.glb',
            ],
            [
                'name' => "Meja Kopi Walnut 'Senja'",
                'umkm_name' => 'Atelier Senja Yogyakarta',
                'whatsapp_number' => '6281678901234',
                'price' => 750000,
                'dimensions' => '115 x 62 x 47 cm',
                'description' => 'Meja kopi dengan rak bawah dari kayu walnut, pas untuk ruang keluarga ukuran sedang.',
                'thumbnail_path' => 'thumbnails/meja-kopi.jpg',
                'model_glb_path' => 'models/meja-kopi.glb',
            ],
            // --- 15 produk tambahan ---
            [
                'name' => "Armchair Single 'Damai'",
                'umkm_name' => 'Rayya Furniture Bandung',
                'whatsapp_number' => '628121000006',
                'price' => 1450000,
                'dimensions' => '79 x 89 x 91 cm',
                'description' => 'Armchair single gaya mid-century rangka walnut dengan dua bantal duduk hijau tebal. Nyaman untuk pojok baca.',
                'thumbnail_path' => 'thumbnails/armchair-damai.jpg',
                'model_glb_path' => 'models/armchair-damai.glb',
            ],
            [
                'name' => "Kursi Makan 'Ratna'",
                'umkm_name' => 'Dwi Karya Furniture Yogyakarta',
                'whatsapp_number' => '628121000007',
                'price' => 475000,
                'dimensions' => '45 x 54 x 86 cm',
                'description' => 'Kursi makan kayu oak dengan sandaran melengkung dan alas duduk berlapis kain. Ringan dan kokoh untuk ruang makan.',
                'thumbnail_path' => 'thumbnails/kursi-makan-ratna.jpg',
                'model_glb_path' => 'models/kursi-makan-ratna.glb',
            ],
            [
                'name' => "Tempat Tidur Double 'Teratai'",
                'umkm_name' => 'Teras Kayu Bogor',
                'whatsapp_number' => '628121000008',
                'price' => 5850000,
                'dimensions' => '184 x 216 x 118 cm',
                'description' => 'Tempat tidur double rangka oak dengan headboard berlapis channel-tufted, kasur, dan selimut rajut lembut.',
                'thumbnail_path' => 'thumbnails/tempat-tidur-teratai.jpg',
                'model_glb_path' => 'models/tempat-tidur-teratai.glb',
            ],
            [
                'name' => "Rak Buku 'Pustaka'",
                'umkm_name' => 'Pustaka Mebel Semarang',
                'whatsapp_number' => '628121000009',
                'price' => 2150000,
                'dimensions' => '90 x 32 x 190 cm',
                'description' => 'Rak buku tinggi dari kayu oak terisi penuh koleksi buku, dengan satu rak miring untuk pajangan dan vas.',
                'thumbnail_path' => 'thumbnails/rak-buku-pustaka.jpg',
                'model_glb_path' => 'models/rak-buku-pustaka.glb',
            ],
            [
                'name' => "Meja Kerja 'Fokus'",
                'umkm_name' => 'Fokus Workspace Surabaya',
                'whatsapp_number' => '628121000010',
                'price' => 1750000,
                'dimensions' => '140 x 70 x 75 cm',
                'description' => 'Meja kerja putih 140 cm dengan tiga laci gantung berkaki besi hitam, rapi untuk ruang kerja di rumah.',
                'thumbnail_path' => 'thumbnails/meja-kerja-fokus.jpg',
                'model_glb_path' => 'models/meja-kerja-fokus.glb',
            ],
            [
                'name' => "Kursi Kantor Putar 'Kerja'",
                'umkm_name' => 'ErgonomiKu Tangerang',
                'whatsapp_number' => '628121000011',
                'price' => 1250000,
                'dimensions' => '67 x 80 x 115 cm',
                'description' => 'Kursi kantor putar dengan sandaran ergonomis, penopang lumbar, armrest, dan dasar bintang lima beroda.',
                'thumbnail_path' => 'thumbnails/kursi-kantor-kerja.jpg',
                'model_glb_path' => 'models/kursi-kantor-kerja.glb',
            ],
            [
                'name' => "Lemari 2 Pintu 'Jati Muda'",
                'umkm_name' => 'Jati Muda Furniture Jepara',
                'whatsapp_number' => '628121000012',
                'price' => 3450000,
                'dimensions' => '107 x 66 x 200 cm',
                'description' => 'Lemari pakaian dua pintu dari kayu oak dengan gagang kuningan, rak dalam, dan gantungan baju.',
                'thumbnail_path' => 'thumbnails/lemari-jati-muda.jpg',
                'model_glb_path' => 'models/lemari-jati-muda.glb',
            ],
            [
                'name' => "Lampu Lantai 'Cahaya'",
                'umkm_name' => 'Cahaya Terang Workshop Bandung',
                'whatsapp_number' => '628121000013',
                'price' => 685000,
                'dimensions' => '47 x 113 x 169 cm',
                'description' => 'Lampu lantai 1,7 m dengan kap drum linen yang menyala hangat, tiang ramping berdetail kuningan.',
                'thumbnail_path' => 'thumbnails/lampu-cahaya.jpg',
                'model_glb_path' => 'models/lampu-cahaya.glb',
            ],
            [
                'name' => "Kursi Wingback 'Ratu'",
                'umkm_name' => 'Ratu Mebel Jakarta',
                'whatsapp_number' => '628121000014',
                'price' => 2250000,
                'dimensions' => '91 x 86 x 120 cm',
                'description' => 'Kursi wingback beludru navy dengan sayap tinggi, lengan gulung, bantal emas, dan kaki walnut bubutan.',
                'thumbnail_path' => 'thumbnails/kursi-wingback-ratu.jpg',
                'model_glb_path' => 'models/kursi-wingback-ratu.glb',
            ],
            [
                'name' => "Kursi Lounge 'Santai'",
                'umkm_name' => 'Santai Living Depok',
                'whatsapp_number' => '628121000015',
                'price' => 1650000,
                'dimensions' => '73 x 90 x 100 cm',
                'description' => 'Kursi lounge rangka oak terang dengan bantalan linen sage yang lepas, santai untuk ruang keluarga.',
                'thumbnail_path' => 'thumbnails/kursi-lounge-santai.jpg',
                'model_glb_path' => 'models/kursi-lounge-santai.glb',
            ],
            [
                'name' => "Kursi Recliner 'Sultan'",
                'umkm_name' => 'Sultan Furniture Medan',
                'whatsapp_number' => '628121000016',
                'price' => 3750000,
                'dimensions' => '107 x 161 x 101 cm',
                'description' => 'Kursi recliner kulit cokelat dengan sandaran miring dan footrest empuk, untuk bersantai maksimal.',
                'thumbnail_path' => 'thumbnails/kursi-recliner-sultan.jpg',
                'model_glb_path' => 'models/kursi-recliner-sultan.glb',
            ],
            [
                'name' => "Kursi Tub 'Lengkung'",
                'umkm_name' => 'Lengkung Artisan Bali',
                'whatsapp_number' => '628121000017',
                'price' => 1850000,
                'dimensions' => '88 x 81 x 85 cm',
                'description' => 'Kursi tub beludru rose dengan sandaran membulat dan kaki kuningan pendek, statement piece untuk ruang tamu.',
                'thumbnail_path' => 'thumbnails/kursi-tub-lengkung.jpg',
                'model_glb_path' => 'models/kursi-tub-lengkung.glb',
            ],
            [
                'name' => "Kursi Club 'Eksekutif'",
                'umkm_name' => 'Eksekutif Living Jakarta',
                'whatsapp_number' => '628121000018',
                'price' => 2450000,
                'dimensions' => '89 x 89 x 81 cm',
                'description' => 'Kursi club kulit cokelat rendah dan dalam dengan lengan lebar berpaku kuningan, kaki walnut pendek.',
                'thumbnail_path' => 'thumbnails/kursi-club-eksekutif.jpg',
                'model_glb_path' => 'models/kursi-club-eksekutif.glb',
            ],
            [
                'name' => "Meja Bundar 'Pilar'",
                'umkm_name' => 'Pilar Mebel Solo',
                'whatsapp_number' => '628121000019',
                'price' => 2850000,
                'dimensions' => '110 x 110 x 75 cm',
                'description' => 'Meja makan bundar walnut 110 cm dengan kaki pilar bubutan berkaki empat melengkung, muat empat orang.',
                'thumbnail_path' => 'thumbnails/meja-bundar-pilar.jpg',
                'model_glb_path' => 'models/meja-bundar-pilar.glb',
            ],
            [
                'name' => "Meja Samping 'Mungil'",
                'umkm_name' => 'Mungil Dekor Tangerang',
                'whatsapp_number' => '628121000020',
                'price' => 425000,
                'dimensions' => '50 x 50 x 55 cm',
                'description' => 'Meja samping oak 50 cm dengan rak bawah untuk buku atau keranjang, kaki lancip elegan.',
                'thumbnail_path' => 'thumbnails/meja-samping-mungil.jpg',
                'model_glb_path' => 'models/meja-samping-mungil.glb',
            ],
            // --- Paket ruangan (beberapa furniture dalam satu model) ---
            [
                'name' => "Paket Kamar 3x3 'Tenang'",
                'umkm_name' => 'Griya Mebel Jepara',
                'whatsapp_number' => '6281234567890',
                'price' => 10410000,
                'dimensions' => '300 x 300 cm (area ruangan)',
                'description' => 'Paket kamar 3x3 meter: Tempat Tidur Double Teratai, Lemari 2 Pintu Jati Muda, Meja Samping Mungil, dan Lampu Lantai Cahaya dalam satu model. Tampilkan sekaligus di kamar Anda lewat AR.',
                'thumbnail_path' => 'thumbnails/paket-kamar-tenang.png',
                'model_glb_path' => 'models/paket-kamar-tenang.glb',
            ],
            [
                'name' => "Paket Ruang Tamu 'Hangat'",
                'umkm_name' => 'Griya Mebel Jepara',
                'whatsapp_number' => '6281234567890',
                'price' => 8900000,
                'dimensions' => '300 x 300 cm (area ruangan)',
                'description' => 'Paket ruang tamu: Sofa Tamu 3 Dudukan Kirana, Meja Kopi Senja, Armchair Damai, dan Kursi Tub Lengkung dalam satu model. Tampilkan sekaligus di ruang tamu Anda lewat AR.',
                'thumbnail_path' => 'thumbnails/paket-ruang-tamu-hangat.png',
                'model_glb_path' => 'models/paket-ruang-tamu-hangat.glb',
            ],
            [
                'name' => "Paket Kerja 'Fokus'",
                'umkm_name' => 'Fokus Workspace Surabaya',
                'whatsapp_number' => '628121000010',
                'price' => 5575000,
                'dimensions' => '300 x 300 cm (area ruangan)',
                'description' => 'Paket kerja: Meja Kerja Fokus, Kursi Kantor Putar Kerja, Rak Buku Pustaka, dan Meja Samping Mungil dalam satu model. Tampilkan sekaligus di sudut kerja Anda lewat AR.',
                'thumbnail_path' => 'thumbnails/paket-kerja-fokus.png',
                'model_glb_path' => 'models/paket-kerja-fokus.glb',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }

        // Attach the matching .usdz (iOS Quick Look) next to each .glb
        // whenever the converted file exists in storage.
        foreach (Product::all() as $product) {
            $usdzPath = 'models/'.pathinfo($product->model_glb_path, PATHINFO_FILENAME).'.usdz';
            if (file_exists(storage_path('app/public/'.$usdzPath))) {
                $product->update(['model_usdz_path' => $usdzPath]);
            }
        }
    }
}
