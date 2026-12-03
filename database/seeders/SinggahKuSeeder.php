<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SinggahKuSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@singgahku.id'],
            [
                'name' => 'Admin SinggahKu',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@singgahku.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('customer123'),
                'role' => 'customer',
            ]
        );

        $agenciesData = [
            [
                'name' => 'Grand Tegal Heritage Hotel',
                'city' => 'Tegal',
                'category' => 'Hotel',
                'address' => 'Jl. Jenderal Sudirman No. 45, Tegal',
                'description' => 'Hotel bernuansa klasik modern di pusat kota Tegal dengan akses mudah ke stasiun dan pusat kuliner.',
                'rooms' => [
                    ['room_type' => 'Superior Room', 'price_per_night' => 380000, 'capacity' => 2, 'stock' => 10, 'facilities' => 'AC, Wi-Fi, TV LED, Sarapan 2 Pax'],
                    ['room_type' => 'Deluxe Room', 'price_per_night' => 520000, 'capacity' => 2, 'stock' => 8, 'facilities' => 'AC, Wi-Fi, Smart TV, Balkon, Sarapan 2 Pax'],
                    ['room_type' => 'Executive Suite', 'price_per_night' => 850000, 'capacity' => 4, 'stock' => 4, 'facilities' => 'AC, Wi-Fi, Ruang Tamu, Bathtub, Sarapan 4 Pax'],
                ],
            ],
            [
                'name' => 'Villa Puncak Guci Asri',
                'city' => 'Tegal',
                'category' => 'Villa',
                'address' => 'Kawasan Wisata Guci, Bumijawa, Tegal',
                'description' => 'Villa sejuk di lereng Gunung Slamet dengan pemandangan pegunungan dan akses pemandian air panas.',
                'rooms' => [
                    ['room_type' => 'Garden Cottage', 'price_per_night' => 450000, 'capacity' => 2, 'stock' => 7, 'facilities' => 'Pemanas Air, Wi-Fi, Teras Taman'],
                    ['room_type' => 'Family Villa 2BR', 'price_per_night' => 950000, 'capacity' => 5, 'stock' => 5, 'facilities' => '2 Kamar Tidur, Dapur Mini, Water Heater, BBQ Area'],
                    ['room_type' => 'Highland Pool Villa', 'price_per_night' => 1450000, 'capacity' => 6, 'stock' => 3, 'facilities' => 'Kolam Renang Hangat, 3 Kamar Tidur, Ruang Keluarga'],
                ],
            ],
            [
                'name' => 'RedDoorz Plus Slawi Raya',
                'city' => 'Slawi',
                'category' => 'Guest House',
                'address' => 'Jl. Ahmad Yani No. 112, Slawi, Tegal',
                'description' => 'Penginapan praktis, bersih, dan ekonomis di pusat pemerintahan Kabupaten Tegal.',
                'rooms' => [
                    ['room_type' => 'RedDoorz Room', 'price_per_night' => 185000, 'capacity' => 2, 'stock' => 12, 'facilities' => 'AC, Wi-Fi Gratis, Shower Air Panas'],
                    ['room_type' => 'RedDoorz Twin', 'price_per_night' => 210000, 'capacity' => 2, 'stock' => 8, 'facilities' => '2 Single Bed, AC, Wi-Fi Gratis, Meja Kerja'],
                    ['room_type' => 'RedDoorz Family', 'price_per_night' => 310000, 'capacity' => 4, 'stock' => 5, 'facilities' => 'King Bed + Single Bed, AC, Wi-Fi Gratis'],
                ],
            ],
            [
                'name' => 'Urban Stay Semarang',
                'city' => 'Semarang',
                'category' => 'Hotel',
                'address' => 'Jl. Pemuda No. 88, Semarang Tengah',
                'description' => 'Akomodasi kota modern dekat kawasan Simpang Lima dan Kota Lama Semarang.',
                'rooms' => [
                    ['room_type' => 'Smart Single', 'price_per_night' => 275000, 'capacity' => 1, 'stock' => 10, 'facilities' => 'AC, Wi-Fi Cepat, Smart TV, Desk Kerja'],
                    ['room_type' => 'Urban Double', 'price_per_night' => 360000, 'capacity' => 2, 'stock' => 9, 'facilities' => 'AC, Wi-Fi Cepat, Smart TV, Coffee Maker'],
                    ['room_type' => 'Corner Suite', 'price_per_night' => 640000, 'capacity' => 3, 'stock' => 4, 'facilities' => 'AC, Wi-Fi Cepat, City View, Sofa Lounge'],
                ],
            ],
            [
                'name' => 'Pesona Malioboro Inn',
                'city' => 'Yogyakarta',
                'category' => 'Guest House',
                'address' => 'Jl. Sosrowijayan No. 27, Gedongtengen, Yogyakarta',
                'description' => 'Penginapan nyaman bergaya Jawa kontemporer hanya beberapa menit berjalan kaki ke Malioboro.',
                'rooms' => [
                    ['room_type' => 'Standard Joglo', 'price_per_night' => 240000, 'capacity' => 2, 'stock' => 10, 'facilities' => 'AC, Wi-Fi, Air Minum, Sarapan Ringan'],
                    ['room_type' => 'Deluxe Heritage', 'price_per_night' => 375000, 'capacity' => 2, 'stock' => 7, 'facilities' => 'AC, Wi-Fi, Balkon, Wardrobe Kayu'],
                    ['room_type' => 'Family Suite', 'price_per_night' => 580000, 'capacity' => 4, 'stock' => 4, 'facilities' => 'AC, Wi-Fi, 2 Bed Besar, Area Santai'],
                ],
            ],
            [
                'name' => 'Bromo Highland Resort',
                'city' => 'Malang',
                'category' => 'Resort',
                'address' => 'Jl. Raya Tumpang - Bromo Km. 14, Malang',
                'description' => 'Resor dataran tinggi dengan udara segar dan panorama perbukitan yang menenangkan.',
                'rooms' => [
                    ['room_type' => 'Valley View Room', 'price_per_night' => 550000, 'capacity' => 2, 'stock' => 8, 'facilities' => 'Water Heater, Wi-Fi, Balkon Lembah, Sarapan'],
                    ['room_type' => 'Highland Cabin', 'price_per_night' => 780000, 'capacity' => 3, 'stock' => 6, 'facilities' => 'Kabin Kayu, Water Heater, Wi-Fi, Perapian Elektrik'],
                    ['room_type' => 'Summit Family Lodge', 'price_per_night' => 1250000, 'capacity' => 5, 'stock' => 3, 'facilities' => '2 Kamar Tidur, Ruang Makan, Teras Luas, Sarapan'],
                ],
            ],
            [
                'name' => 'Dago Boutique Hotel Bandung',
                'city' => 'Bandung',
                'category' => 'Hotel',
                'address' => 'Jl. Ir. H. Juanda No. 154, Dago, Bandung',
                'description' => 'Hotel butik bergaya modern minimalis di jalur Dago dengan kafe dan area bersantai.',
                'rooms' => [
                    ['room_type' => 'Boutique Queen', 'price_per_night' => 420000, 'capacity' => 2, 'stock' => 9, 'facilities' => 'AC, Wi-Fi, TV Kabel, Amenity Lengkap'],
                    ['room_type' => 'Dago Deluxe', 'price_per_night' => 590000, 'capacity' => 2, 'stock' => 6, 'facilities' => 'AC, Wi-Fi, Balkon, Minibar, Sarapan 2 Pax'],
                    ['room_type' => 'Junior Suite', 'price_per_night' => 890000, 'capacity' => 3, 'stock' => 3, 'facilities' => 'AC, Wi-Fi, Living Area, Bathtub, Sarapan 2 Pax'],
                ],
            ],
            [
                'name' => 'Kuta Breeze Villa Bali',
                'city' => 'Badung',
                'category' => 'Villa',
                'address' => 'Jl. Kartika Plaza No. 64, Kuta, Badung, Bali',
                'description' => 'Villa tropis modern dekat pantai Kuta dengan suasana privat dan kolam renang pribadi.',
                'rooms' => [
                    ['room_type' => 'Tropical Studio', 'price_per_night' => 620000, 'capacity' => 2, 'stock' => 8, 'facilities' => 'AC, Wi-Fi, Smart TV, Teras Tropis'],
                    ['room_type' => 'One Bedroom Pool Villa', 'price_per_night' => 1150000, 'capacity' => 2, 'stock' => 5, 'facilities' => 'Private Pool, Bathtub Terbuka, Dapur, Sarapan'],
                    ['room_type' => 'Two Bedroom Breeze Villa', 'price_per_night' => 1850000, 'capacity' => 4, 'stock' => 3, 'facilities' => 'Private Pool, 2 Kamar Tidur, Ruang Tamu Semi-Outdoor'],
                ],
            ],
        ];

        foreach ($agenciesData as $index => $data) {
            $rooms = $data['rooms'];
            unset($data['rooms']);

            $agency = Agency::create($data);
            $agency->rooms()->createMany($rooms);

            if ($index < 4) {
                Review::create([
                    'user_id' => $customer->id,
                    'agency_id' => $agency->id,
                    'rating' => 5,
                    'comment' => 'Pelayanan ramah, kamar bersih, dan proses pemesanan lewat SinggahKu sangat praktis.',
                ]);
            }
        }
    }
}