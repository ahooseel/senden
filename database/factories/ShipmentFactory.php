<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentFactory extends Factory
{
    public function definition(): array
    {
        $names = [
            'Teuku Rizky Pratama',
            'Cut Putri Safira',
            'Muhammad Alif',
            'Nurul Husna',
            'Teuku Hafiz Ramadhan',
            'Cut Nadia Maulida',
            'Rizky Maulana',
            'Rahmawati',
            'Zaki Mubarak',
            'Aulia Rahmi',
            'Fajar Siddiq',
            'Dara Intan',
        ];

        $areas = [
            'Ulee Kareng, Banda Aceh',
            'Baiturrahman, Banda Aceh',
            'Kopelma Darussalam, Syiah Kuala, Banda Aceh',
            'Lueng Bata, Banda Aceh',
            'Kuta Alam, Banda Aceh',
            'Lampineung, Banda Aceh',
        ];

        $streets = [
            'Jl. T. Hasan Dek',
            'Jl. Teuku Umar',
            'Jl. Sultan Iskandar Muda',
            'Jl. Syiah Kuala',
            'Jl. Prada Utama',
            'Jl. Prof. Ali Hasyimi',
        ];

        $items = [
            'Dokumen Kampus',
            'Kue Basah & Timphan',
            'Kopi Gayo Bubuk',
            'Paket Pakaian',
            'Aksesoris HP',
            'Makanan Siap Santap',
        ];

        $notes = [
            'Hubungi lewat WhatsApp sebelum sampai.',
            'Titip di rumah warna hijau dekat simpang.',
            'Hati-hati barang mudah penyok.',
            'Bisa diantar siang atau sore hari.',
            null,
        ];

        $pickupArea = fake()->randomElement($areas);
        $deliveryArea = fake()->randomElement($areas);

        return [
            'tracking_code' => 'SND-' . fake()->unique()->numerify('######'),
            'sender_name' => fake()->randomElement($names),
            'sender_phone' => '08' . fake()->randomElement(['11', '12', '13', '21', '22', '52', '53']) . fake()->numerify('#######'),
            'receiver_name' => fake()->randomElement($names),
            'receiver_phone' => '08' . fake()->randomElement(['11', '12', '13', '21', '22', '52', '53']) . fake()->numerify('#######'),
            'pickup_address' => fake()->randomElement($streets) . ' No. ' . fake()->numberBetween(1, 95) . ', ' . $pickupArea,
            'delivery_address' => fake()->randomElement($streets) . ' No. ' . fake()->numberBetween(1, 95) . ', ' . $deliveryArea,
            'item_name' => fake()->randomElement($items),
            'weight_kg' => fake()->randomFloat(1, 0.5, 8.0),
            'shipping_fee' => fake()->randomElement([10000, 12000, 15000, 18000, 20000, 25000]),
            'status' => fake()->randomElement(['menunggu', 'diantar', 'selesai', 'dibatalkan']),
            'notes' => fake()->randomElement($notes),
        ];
    }
}