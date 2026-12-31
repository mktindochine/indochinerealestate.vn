<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class PopulateProjectCoordinates extends Command
{
    protected $signature = 'projects:populate-coordinates {--force : Overwrite existing coordinates}';
    protected $description = 'Populate lat/lng coordinates for projects from Google Maps links or province centers';

    private array $provinceCoords = [
        'thanh-pho-ha-noi' => [21.0285, 105.8542],
        'ha-noi' => [21.0285, 105.8542],
        'thanh-pho-ho-chi-minh' => [10.7769, 106.7009],
        'ho-chi-minh' => [10.7769, 106.7009],
        'thanh-pho-da-nang' => [16.0544, 108.2022],
        'da-nang' => [16.0544, 108.2022],
        'thanh-pho-hai-phong' => [20.8449, 106.6881],
        'hai-phong' => [20.8449, 106.6881],
        'thanh-pho-can-tho' => [10.0452, 105.7469],
        'can-tho' => [10.0452, 105.7469],
        'binh-duong' => [11.1636, 106.6770],
        'dong-nai' => [10.9574, 106.8427],
        'ba-ria-vung-tau' => [10.4114, 107.1362],
        'long-an' => [10.6086, 106.4050],
        'tay-ninh' => [11.3352, 106.1099],
        'binh-phuoc' => [11.7512, 106.7235],
        'kien-giang' => [10.0125, 105.0809],
        'phu-quoc' => [10.2899, 103.9840],
        'khanh-hoa' => [12.2388, 109.1967],
        'binh-thuan' => [10.9289, 108.1021],
        'ninh-thuan' => [11.5646, 108.9886],
        'lam-dong' => [11.9404, 108.4583],
        'quang-nam' => [15.5394, 108.0191],
        'thua-thien-hue' => [16.4637, 107.5909],
        'thanh-pho-hue' => [16.4637, 107.5909],
        'quang-ninh' => [20.9599, 107.0425],
        'bac-ninh' => [21.1861, 106.0763],
        'hung-yen' => [20.9350, 105.9610],
        'hai-duong' => [20.9373, 106.3146],
        'vinh-phuc' => [21.3089, 105.6049],
        'bac-giang' => [21.2731, 106.1946],
        'thai-nguyen' => [21.5942, 105.8482],
        'phu-tho' => [21.3227, 105.4019],
        'ninh-binh' => [20.2506, 105.9745],
        'ha-nam' => [20.5411, 105.9229],
        'nam-dinh' => [20.4388, 106.1621],
        'thai-binh' => [20.4463, 106.3366],
        'hoa-binh' => [20.8133, 105.3383],
        'lao-cai' => [22.4856, 103.9707],
        'thanh-hoa' => [19.8067, 105.7852],
        'nghe-an' => [18.6796, 105.6813],
        'ha-tinh' => [18.3559, 105.8877],
        'quang-binh' => [17.4689, 106.6223],
        'quang-tri' => [16.7504, 107.1856],
        'quang-ngai' => [15.1214, 108.8044],
        'binh-dinh' => [13.7830, 109.2197],
        'phu-yen' => [13.0955, 109.3209],
        'dak-lak' => [12.6667, 108.0500],
        'gia-lai' => [13.9833, 108.0000],
        'an-giang' => [10.3864, 105.4352],
        'tien-giang' => [10.3600, 106.3600],
        'ben-tre' => [10.2434, 106.3756],
        'vinh-long' => [10.2537, 105.9722],
        'dong-thap' => [10.4590, 105.6325],
        'ca-mau' => [9.1768, 105.1524],
    ];

    public function handle(): int
    {
        $projects = Post::with(['Province.translations'])
            ->where('sort_by', 'Product')
            ->where('status', 'true')
            ->orderBy('id', 'asc')
            ->get();

        $fromMaps = 0;
        $fromProvince = 0;
        $provinceIndex = [];

        foreach ($projects as $project) {
            if (!$this->option('force') && $project->lat && $project->lng) {
                continue;
            }

            $coords = null;

            if (!empty($project->maps)) {
                $coords = $this->extractFromMapsUrl($project->maps);
                if ($coords) {
                    $fromMaps++;
                }
            }

            if (!$coords) {
                $slug = $project->Province?->getRawOriginal('slug') ?: ($project->Province?->slug ?? '');
                $base = $this->provinceCoords[$slug] ?? [16.0544, 108.2022];

                $idx = $provinceIndex[$slug] ?? 0;
                $provinceIndex[$slug] = $idx + 1;

                // Spiral jitter so multiple projects in the same province don't stack on top of each other
                $angle = $idx * 2.3999632; // golden angle in radians
                $radius = $idx === 0 ? 0 : 0.018 * sqrt($idx);
                $lat = round($base[0] + $radius * cos($angle), 6);
                $lng = round($base[1] + $radius * sin($angle), 6);

                $coords = [$lat, $lng];
                $fromProvince++;
            }

            $project->lat = $coords[0];
            $project->lng = $coords[1];
            $project->save();
        }

        $this->info("Done! Total: {$projects->count()} | From Google Maps links: {$fromMaps} | From province centers: {$fromProvince}");
        return self::SUCCESS;
    }

    private function extractFromMapsUrl(string $url): ?array
    {
        $url = trim($url);
        if (!str_starts_with($url, 'http')) {
            return null;
        }

        $targetUrl = $url;
        if (str_contains($url, 'maps.app.goo.gl') || str_contains($url, 'goo.gl/maps')) {
            try {
                $response = Http::timeout(6)
                    ->withOptions(['allow_redirects' => ['track_redirects' => true]])
                    ->get($url);
                $redirects = $response->header('X-Guzzle-Redirect-History');
                if (is_array($redirects) && !empty($redirects)) {
                    $targetUrl = end($redirects);
                } elseif (is_string($redirects) && $redirects !== '') {
                    $parts = array_map('trim', explode(',', $redirects));
                    $targetUrl = end($parts);
                } else {
                    $targetUrl = (string) $response->effectiveUri();
                }
            } catch (\Throwable $e) {
                return null;
            }
        }

        // Match !3dLAT!4dLNG (most accurate pin location)
        if (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $targetUrl, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }
        // Match @LAT,LNG
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $targetUrl, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }
        // Match q=LAT,LNG
        if (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $targetUrl, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        return null;
    }
}
