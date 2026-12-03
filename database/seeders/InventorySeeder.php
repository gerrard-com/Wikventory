<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Tenis Meja',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan tenis meja.',
                'items' => [
                    ['name' => 'Tenis meja robot 1 set', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Paket bat pingpong original Butterfly', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Bola pingpong dhs B3', 'unit' => 'Unit', 'quantity' => 20],
                    ['name' => 'Bola tenis meja kantong', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Meja tenis meja Nextsist 18', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Bat pingpong df', 'unit' => 'Unit', 'quantity' => 20],
                    ['name' => 'Bola pingpong isi 100', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Sketsel/pembatas bola untuk latihan', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Table skor', 'unit' => 'Pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Voli',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan voli.',
                'items' => [
                    ['name' => 'Net voli midzuda', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Bola volly mikasa V330', 'unit' => 'Unit', 'quantity' => 10],
                    ['name' => 'Papan strategi voli', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Karet latihan resisten', 'unit' => 'Pcs', 'quantity' => 2],
                ],
            ],
            [
                'name' => 'Basket',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan basket.',
                'items' => [
                    ['name' => 'Bola Basket Molten bg 4500 size 6 dan 7 original', 'unit' => 'Unit', 'quantity' => 8],
                    ['name' => 'Papan score digital Basket/futsal', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Ring basket bounce ori', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Jersey basket', 'unit' => 'Pcs', 'quantity' => 15],
                    ['name' => 'Jaring ring basket molten original', 'unit' => 'Unit', 'quantity' => 2],
                ],
            ],
            [
                'name' => 'Futsal',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan futsal.',
                'items' => [
                    ['name' => 'Bola futsal specs ruma pro macth', 'unit' => 'Unit', 'quantity' => 12],
                    ['name' => 'Bola futsal specs palapa 2024', 'unit' => 'Unit', 'quantity' => 10],
                    ['name' => 'Pole agility', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Ring agility satuan', 'unit' => 'Unit', 'quantity' => 10],
                    ['name' => 'Cones mangkok set specs', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Rompi berbagai warna', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Cone 23 cm isi 12', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Skipping ketler', 'unit' => 'Unit', 'quantity' => 12],
                    ['name' => 'Hand grip cima', 'unit' => 'Unit', 'quantity' => 12],
                    ['name' => 'Peluit', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Agility Ladder', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Kit/Alat Futsal', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Kostum Jersey (Baju dan celana) Tulisan Wikrama', 'unit' => 'Pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Bulutangkis',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan bulutangkis.',
                'items' => [
                    ['name' => 'Grip raket N1', 'unit' => 'Unit', 'quantity' => 5],
                    ['name' => 'Senar BG 66 ultimax', 'unit' => 'Unit', 'quantity' => 5],
                    ['name' => 'Shuttlecock pastra silver', 'unit' => 'Unit', 'quantity' => 20],
                ],
            ],
            [
                'name' => 'Band',
                'type' => 'Seni',
                'description' => 'Peralatan kegiatan band.',
                'items' => [
                    ['name' => 'Stand Keyboard', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Yamaha YRS23 YRS-23 YRS 23 Recorder Suling Original', 'unit' => 'Unit', 'quantity' => 5],
                    ['name' => 'Harmonika Harmonica Suzuki Folk Master 10 Hole 1072 Nada D', 'unit' => 'Unit', 'quantity' => 3],
                    ['name' => 'Yamaha Gitar Klasik CS40', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Wolfstrom PALATINO - Biola Violin Klasik Full Set Ukuran 4/4', 'unit' => 'Unit', 'quantity' => 3],
                    ['name' => 'Djabon Senar gitar elektrik', 'unit' => 'Unit', 'quantity' => 15],
                    ['name' => 'Tas Keyboard Yamaha', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Mixer Audio Yamaha MG-10 XU', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Stand Partitur Paladin SB26', 'unit' => 'Unit', 'quantity' => 3],
                    ['name' => 'Microphone kabel Ashley i200', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Amplifier 8 output stereo', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Kabel Jack Monitor 10 Meter', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Kabel Mic XLR 7 Meter', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Stand Mic', 'unit' => 'Pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Sepak Bola',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan sepak bola.',
                'items' => [
                    ['name' => 'Bola sepak palapa 2024', 'unit' => 'Unit', 'quantity' => 12],
                    ['name' => 'Bola sepak palapa 2024 (cadangan)', 'unit' => 'Unit', 'quantity' => 10],
                    ['name' => 'Hurdle jump 30cm', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Hurdle jump 30cm (tambahan)', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Slalom Pole', 'unit' => 'Set', 'quantity' => 0],
                    ['name' => 'Tas Ransel Bola', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Pompa Bola', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Stopwatch Digital', 'unit' => 'Pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Taekwondo',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan taekwondo.',
                'items' => [
                    ['name' => 'Body taekwondo merah biru', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Pelindung kemaluan/sinca', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Head guard taekwondo', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Head guard', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Samsak', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Target kick 40*60cm', 'unit' => 'Unit', 'quantity' => 4],
                ],
            ],
            [
                'name' => 'Silat',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan silat.',
                'items' => [
                    ['name' => 'Golok seni silat', 'unit' => 'Unit', 'quantity' => 1],
                    ['name' => 'Accessories seni /dodot silat sembong', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Pelindung tulang kering silat', 'unit' => 'Unit', 'quantity' => 4],
                    ['name' => 'Pecing pad bintik', 'unit' => 'Unit', 'quantity' => 3],
                    ['name' => 'Toya seni', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Body protector silat biru/merah', 'unit' => 'Unit', 'quantity' => 4],
                    ['name' => 'Body Protector NXTY ukuran L', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Body Protector NXTY ukuran XL', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Dodot', 'unit' => 'Pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Karate',
                'type' => 'Olahraga',
                'description' => 'Peralatan kegiatan karate.',
                'items' => [
                    ['name' => 'Punching pad bintik/target double', 'unit' => 'Unit', 'quantity' => 5],
                    ['name' => 'Karet latihan resisten', 'unit' => 'Unit', 'quantity' => 12],
                    ['name' => 'Target single', 'unit' => 'Unit', 'quantity' => 5],
                    ['name' => 'Alat Target Karate', 'unit' => 'Pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Teater',
                'type' => 'Seni',
                'description' => 'Peralatan kegiatan teater.',
                'items' => [
                    ['name' => 'Mic wireless', 'unit' => 'Pcs', 'quantity' => 0],
                    ['name' => 'Kain Hitam', 'unit' => 'Meter', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Keputrian',
                'type' => 'Kegiatan',
                'description' => 'Peralatan kegiatan keputrian.',
                'items' => [
                    ['name' => 'Dakron', 'unit' => 'kg', 'quantity' => 0],
                    ['name' => 'Kawat bulu pipe', 'unit' => 'pack', 'quantity' => 0],
                    ['name' => 'Kain canvas', 'unit' => 'meter', 'quantity' => 0],
                    ['name' => 'Resleting', 'unit' => 'pcs', 'quantity' => 0],
                    ['name' => 'Kompor Portable', 'unit' => 'pcs', 'quantity' => 0],
                    ['name' => 'Isi gas', 'unit' => 'pcs', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Hadroh',
                'type' => 'Seni',
                'description' => 'Peralatan kegiatan hadroh.',
                'items' => [
                    ['name' => '1 Set Hadroh', 'unit' => 'set', 'quantity' => 0],
                ],
            ],
            [
                'name' => 'Angklung',
                'type' => 'Seni',
                'description' => 'Peralatan kegiatan angklung.',
                'items' => [
                    ['name' => 'Alat Angklung', 'unit' => 'set', 'quantity' => 3],
                ],
            ],
            [
                'name' => 'Degung',
                'type' => 'Seni',
                'description' => 'Peralatan kegiatan degung.',
                'items' => [
                    ['name' => 'Alat Degung', 'unit' => 'set', 'quantity' => 2],
                ],
            ],
            [
                'name' => 'Peralatan Umum',
                'type' => 'Umum',
                'description' => 'Peralatan umum yang tidak terikat kategori kegiatan tertentu.',
                'items' => [
                    ['name' => 'Medicine ball 3 kg', 'unit' => 'Unit', 'quantity' => 3],
                    ['name' => 'Bola medicine 6 kg', 'unit' => 'Unit', 'quantity' => 3],
                    ['name' => 'Star 3', 'unit' => 'Unit', 'quantity' => 2],
                    ['name' => 'Peluit sonic original fox40', 'unit' => 'Unit', 'quantity' => 4],
                ],
            ],
        ];

        foreach ($data as $categoryData) {
            $category = Category::updateOrCreate(
                ['name' => $categoryData['name']],
                [
                    'type' => $categoryData['type'],
                    'description' => $categoryData['description'],
                ]
            );

            foreach ($categoryData['items'] as $item) {
                Inventory::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                    ],
                    [
                        'unit' => $item['unit'],
                        'quantity' => $item['quantity'],
                        'condition_status' => 'baik',
                        'location' => 'Gudang Sarpras',
                    ]
                );
            }
        }
    }
}
