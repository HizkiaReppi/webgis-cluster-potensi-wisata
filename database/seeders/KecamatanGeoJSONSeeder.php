<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Database\Seeder;

class KecamatanGeoJSONSeeder extends Seeder
{
    private array $kecamatanMapping = [
        'TomohonBarat' => [
            'slug' => 'tomohon-barat',
            'nama' => 'Tomohon Barat',
            'kelurahans' => ['Taratara', 'Taratara Dua', 'Taratara Satu', 'Taratara Tiga', 'Woloan Dua', 'Woloan Satu', 'Woloan Satu Utara', 'Woloan Tiga'],
        ],
        'TomohonSelatan' => [
            'slug' => 'tomohon-selatan',
            'nama' => 'Tomohon Selatan',
            'kelurahans' => ['Kampung Jawa', 'Lahendong', 'Lansot', 'Pangolombian', 'Pinaras', 'Tondangow', 'Tumatangtang', 'Tumatangtang Satu', 'Uluindano', 'Walian', 'Walian Dua', 'Walian Satu'],
        ],
        'TomohonTengah' => [
            'slug' => 'tomohon-tengah',
            'nama' => 'Tomohon Tengah',
            'kelurahans' => ['Kamasi', 'Kamasi Satu', 'Kolongan', 'Kolongan Satu', 'Matani Dua', 'Matani Satu', 'Matani Tiga', 'Talete Dua', 'Talete Satu'],
        ],
        'TomohonTimur' => [
            'slug' => 'tomohon-timur',
            'nama' => 'Tomohon Timur',
            'kelurahans' => ['Kumelembuai', 'Paslaten Dua', 'Paslaten Satu', 'Rurukan', 'Rurukan Satu'],
        ],
        'TomohonUtara' => [
            'slug' => 'tomohon-utara',
            'nama' => 'Tomohon Utara',
            'kelurahans' => ['Kakaskasen', 'Kakaskasen Dua', 'Kakaskasen Satu', 'Kakaskasen Tiga', 'Kayawu', 'Kinilow', 'Kinilow Satu', 'Tinoor Dua', 'Tinoor Satu', 'Wailan'],
        ],
    ];

    public function run(): void
    {
        $kelurahanGeoJsonPath = storage_path('app/public/gis/tomohon_kelurahan.geojson');

        if (! file_exists($kelurahanGeoJsonPath)) {
            $this->command->error('GeoJSON file not found: '.$kelurahanGeoJsonPath);

            return;
        }

        $geoJson = json_decode(file_get_contents($kelurahanGeoJsonPath), true);

        if (! isset($geoJson['features'])) {
            $this->command->error('Invalid GeoJSON format');

            return;
        }

        // Group kelurahan by kecamatan (NAME_3)
        $kecamatanPolygons = [];
        foreach ($geoJson['features'] as $feature) {
            $properties = $feature['properties'] ?? [];
            $kecamatanName = $properties['NAME_3'] ?? null;
            $geometry = $feature['geometry'] ?? null;

            if (! $kecamatanName || ! $geometry) {
                continue;
            }

            if (! isset($kecamatanPolygons[$kecamatanName])) {
                $kecamatanPolygons[$kecamatanName] = [];
            }
            $kecamatanPolygons[$kecamatanName][] = $geometry;
        }

        $created = 0;
        $updated = 0;

        foreach ($this->kecamatanMapping as $geoName => $data) {
            $kecamatan = Kecamatan::where('slug', $data['slug'])->first();

            if (! $kecamatan) {
                $this->command->warn("Kecamatan not found: {$data['slug']}");

                continue;
            }

            // Calculate centroid from all kelurahan in this kecamatan
            $allPoints = [];
            foreach ($kecamatanPolygons[$geoName] ?? [] as $geometry) {
                $points = $this->extractPoints($geometry);
                $allPoints = array_merge($allPoints, $points);
            }

            $centroid = $this->calculateCentroid($allPoints);

            // Get first polygon's geometry as kecamatan boundary (simplified - could merge all)
            $polygon = $kecamatanPolygons[$geoName][0] ?? null;

            $updateData = [
                'latitude' => $centroid['lat'],
                'longitude' => $centroid['lng'],
                'polygon_geojson' => $polygon ? [
                    'type' => $polygon['type'] ?? 'Polygon',
                    'coordinates' => $polygon['coordinates'] ?? [],
                ] : null,
            ];

            if ($kecamatan->latitude) {
                $kecamatan->update($updateData);
                $updated++;
            } else {
                $kecamatan->update($updateData);
                $updated++;
            }

            $this->command->info("Updated kecamatan: {$data['nama']} (centroid: {$centroid['lat']}, {$centroid['lng']})");
        }

        $this->command->info('Kecamatan GeoJSON Seeder completed:');
        $this->command->info("  - Updated: {$updated}");
    }

    private function calculateCentroid(array $points): array
    {
        if (empty($points)) {
            return ['lat' => 0, 'lng' => 0];
        }

        $sumLat = 0;
        $sumLng = 0;
        $count = count($points);

        foreach ($points as $point) {
            $sumLng += $point[0]; // longitude
            $sumLat += $point[1]; // latitude
        }

        return [
            'lat' => round($sumLat / $count, 8),
            'lng' => round($sumLng / $count, 8),
        ];
    }

    private function extractPoints(array $geometry): array
    {
        $points = [];

        switch ($geometry['type'] ?? '') {
            case 'Polygon':
                foreach ($geometry['coordinates'][0] as $ring) {
                    $points[] = $ring;
                }
                break;

            case 'MultiPolygon':
                foreach ($geometry['coordinates'] as $polygon) {
                    foreach ($polygon[0] as $ring) {
                        $points[] = $ring;
                    }
                }
                break;
        }

        return $points;
    }
}
