<?php

namespace Database\Seeders;

use App\Http\Controllers\Frontend\HomeController;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = HomeController::getServicesCatalog();

        $packageSlugs = ['vastu-review', 'vastu-interior', 'complete-astro-vastu'];

        $sortOrder = 1;
        foreach ($catalog as $slug => $item) {
            $isPackage = in_array($slug, $packageSlugs);

            // Determine duration minutes based on existing duration text
            $durationMinutes = 60;
            if (str_contains(strtolower($item['duration'] ?? ''), '30') || str_contains(strtolower($item['duration'] ?? ''), '45')) {
                $durationMinutes = 30;
            } elseif (str_contains(strtolower($item['duration'] ?? ''), '90') || str_contains(strtolower($item['duration'] ?? ''), '120')) {
                $durationMinutes = 90;
            } elseif (str_contains(strtolower($item['duration'] ?? ''), 'full-day') || str_contains(strtolower($item['duration'] ?? ''), 'half-day')) {
                $durationMinutes = 120;
            }

            Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'service_type'     => $isPackage ? 'package' : 'additional',
                    'title'            => $item['title'],
                    'tagline'          => $item['tagline'] ?? null,
                    'badge'            => $item['badge'] ?? null,
                    'image'            => $item['image'] ?? null,
                    'price'            => $item['price'],
                    'price_note'       => $item['price_note'] ?? null,
                    'duration_minutes' => $durationMinutes,
                    'duration_text'    => $item['duration'] ?? '60 Minutes',
                    'mode'             => $item['mode'] ?? 'Live Online Consultation',
                    'revisions'        => $item['revisions'] ?? '1 Revision Round',
                    'short_desc'       => $item['short_desc'] ?? null,
                    'overview'         => $item['overview'] ?? null,
                    'deliverables'     => $item['deliverables'] ?? [],
                    'ideal_for'        => $item['ideal_for'] ?? null,
                    'sort_order'       => $sortOrder++,
                    'status'           => true,
                ]
            );
        }
    }
}

