<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Product Categories
        $categories = [
            [
                'name'        => 'Rudraksha',
                'slug'        => 'rudraksha',
                'description' => 'Genuine Nepali and Indonesian sacred Rudraksha beads and malas.',
                'status'      => true,
            ],
            [
                'name'        => 'Gemstones',
                'slug'        => 'gemstones',
                'description' => '100% lab certified natural Vedic astrological gemstones.',
                'status'      => true,
            ],
            [
                'name'        => 'Yantras',
                'slug'        => 'yantras',
                'description' => 'Prana-pratishthit sacred geometric copper and brass yantras.',
                'status'      => true,
            ],
            [
                'name'        => 'Vastu Items',
                'slug'        => 'vastu-items',
                'description' => 'Pyramids, helixes, and directional energy enhancers for home and office.',
                'status'      => true,
            ],
        ];

        $catMap = [];
        foreach ($categories as $catData) {
            $cat = ProductCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
            $catMap[$catData['slug']] = $cat->id;
        }

        // 2. Seed 5 High-Quality Astrology Products
        $products = [
            [
                'category_slug'     => 'rudraksha',
                'name'              => '5 Mukhi Original Nepali Rudraksha Mala (108+1 Beads)',
                'slug'              => '5-mukhi-original-nepali-rudraksha-mala',
                'price'             => 1499.00,
                'mrp'               => 2499.00,
                'stock'             => 25,
                'short_description' => 'Authentic natural 5 Mukhi Nepali Rudraksha Mala energized for peace of mind, health, and positive spiritual vibrations.',
                'description'       => 'Made with 108+1 genuine Nepali beads of 5 Mukhi Rudraksha. Ruled by Lord Shiva and Jupiter (Guru). Helps in balancing blood pressure, relieving mental stress, and deepening meditation practices. Comes with a Lab Testing Certificate and instructions on how to wear.',
                'status'            => true,
            ],
            [
                'category_slug'     => 'gemstones',
                'name'              => 'Certified Natural Yellow Sapphire (Pukhraj - 5.25 Ratti)',
                'slug'              => 'certified-natural-yellow-sapphire-pukhraj',
                'price'             => 6999.00,
                'mrp'               => 9999.00,
                'stock'             => 8,
                'short_description' => '100% natural, unheated, certified Ceylon Yellow Sapphire for wealth, career growth, and wisdom.',
                'description'       => 'Bestows spiritual grace, academic excellence, and business expansion. Ruled by Jupiter (Brihaspati). Recommended for Sagittarius (Dhanu), Pisces (Meen), and Aries (Mesh) ascendants. Tested and certified by Government accredited gemological laboratory.',
                'status'            => true,
            ],
            [
                'category_slug'     => 'yantras',
                'name'              => 'Shree Yantra on Sacred Brass Plate (Gold Plated - 3x3 Inch)',
                'slug'              => 'shree-yantra-on-sacred-brass-plate-gold-plated',
                'price'             => 899.00,
                'mrp'               => 1499.00,
                'stock'             => 40,
                'short_description' => 'Energized Maha Meru Shree Yantra crafted on pure brass to attract wealth, harmony, and prosperity into home or office.',
                'description'       => 'The Shree Yantra is the mother of all yantras, symbolizing the divine cosmic energy of Goddess Mahalakshmi. Placing it in the North or North-East direction clears financial obstacles and brings continuous abundance. Fully energized via Vedic mantras.',
                'status'            => true,
            ],
            [
                'category_slug'     => 'gemstones',
                'name'              => 'Natural Sphatik Mala (Pure Quartz Crystal - 108 Beads)',
                'slug'              => 'natural-sphatik-mala-pure-quartz-crystal',
                'price'             => 1199.00,
                'mrp'               => 1899.00,
                'stock'             => 20,
                'short_description' => 'High-grade diamond-cut pure Sphatik (Quartz) Mala for mental calmness, cooling body heat, and Goddess Saraswati chanting.',
                'description'       => 'Sphatik is an exceptionally pure crystalline stone associated with Venus (Shukra) and the Moon. It absorbs negative radiation, cools fiery temperaments, and enhances memory and concentration. Ideal for daily mantra japa and meditation.',
                'status'            => true,
            ],
            [
                'category_slug'     => 'vastu-items',
                'name'              => 'Copper Vastu Directional Energy Pyramid (Multilayered)',
                'slug'              => 'copper-vastu-directional-energy-pyramid',
                'price'             => 1799.00,
                'mrp'               => 2599.00,
                'stock'             => 15,
                'short_description' => '100% pure copper multi-layer Vastu pyramid designed to neutralize structural defects and energize dead corners.',
                'description'       => 'Designed in strict accordance with sacred Vedic geometry. Highly recommended for correcting entrance defects, toilet in North-East, or kitchen in North. Emits powerful positive bio-energy field that neutralizes geopathic stress without any civil demolition.',
                'status'            => true,
            ],
        ];

        foreach ($products as $prodData) {
            $catId = $catMap[$prodData['category_slug']] ?? null;

            Product::updateOrCreate(
                ['slug' => $prodData['slug']],
                [
                    'category_id'       => $catId,
                    'name'              => $prodData['name'],
                    'slug'              => $prodData['slug'],
                    'price'             => $prodData['price'],
                    'mrp'               => $prodData['mrp'],
                    'stock'             => $prodData['stock'],
                    'short_description' => $prodData['short_description'],
                    'description'       => $prodData['description'],
                    'status'            => $prodData['status'],
                    'image'             => null, // User will add images from admin panel
                ]
            );
        }
    }
}

