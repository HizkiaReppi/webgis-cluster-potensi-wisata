<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KelurahanGeoJSONSeeder extends Seeder
{
    private array $nameMapping = [
        // Format: 'geojson_name' => 'database_name'
        // TomohonBarat
        'Taratara' => 'Taratara',
        'TarataraDua' => 'Taratara Dua',
        'TarataraSatu' => 'Taratara Satu',
        'TarataraTiga' => 'Taratara Tiga',
        'WoloanDua' => 'Woloan Dua',
        'WoloanSatu' => 'Woloan Satu',
        'WoloanSatuUtara' => 'Woloan Satu Utara',
        'WoloanTiga' => 'Woloan Tiga',

        // TomohonSelatan
        'KampungJawa' => 'Kampung Jawa',
        'Lahendong' => 'Lahendong',
        'Lansot' => 'Lansot',
        'Pangolombian' => 'Pangolombian',
        'Pinaras' => 'Pinaras',
        'Tondangow' => 'Tondangow',
        'Tumatangtang' => 'Tumatangtang',
        'TumatangtangSatu' => 'Tumatangtang Satu',
        'Uluindano' => 'Uluindano',
        'Walian' => 'Walian',
        'WalianDua' => 'Walian Dua',
        'WalianSatu' => 'Walian Satu',

        // TomohonTengah
        'Kamasi' => 'Kamasi',
        'KamasiSatu' => 'Kamasi Satu',
        'Kolongan' => 'Kolongan',
        'KolonganSatu' => 'Kolongan Satu',
        'MataniDua' => 'Matani Dua',
        'MataniSatu' => 'Matani Satu',
        'MataniTiga' => 'Matani Tiga',
        'TaleteDua' => 'Talete Dua',
        'TaleteSatu' => 'Talete Satu',

        // TomohonTimur
        'Kumelembuai' => 'Kumelembuai',
        'PaslatenDua' => 'Paslaten Dua',
        'PaslatenSatu' => 'Paslaten Satu',
        'Rurukan' => 'Rurukan',
        'RurukanSatu' => 'Rurukan Satu',

        // TomohonUtara
        'Kakaskasen' => 'Kakaskasen',
        'KakaskasenDua' => 'Kakaskasen Dua',
        'KakaskasenSatu' => 'Kakaskasen Satu',
        'KakaskasenTiga' => 'Kakaskasen Tiga',
        'Kayawu' => 'Kayawu',
        'Kinilow' => 'Kinilow',
        'KinilowSatu' => 'Kinilow Satu',
        'TinoorDua' => 'Tinoor Dua',
        'TinoorSatu' => 'Tinoor Satu',
        'Wailan' => 'Wailan',
    ];

    private array $kecamatanMapping = [
        'TomohonBarat' => 'tomohon-barat',
        'TomohonSelatan' => 'tomohon-selatan',
        'TomohonTengah' => 'tomohon-tengah',
        'TomohonTimur' => 'tomohon-timur',
        'TomohonUtara' => 'tomohon-utara',
    ];

    public function run(): void
    {
        $geoJsonPath = storage_path('app/public/gis/tomohon_kelurahan.geojson');

        if (! file_exists($geoJsonPath)) {
            $this->command->error('GeoJSON file not found: '.$geoJsonPath);

            return;
        }

        $geoJson = json_decode(file_get_contents($geoJsonPath), true);

        if (! isset($geoJson['features'])) {
            $this->command->error('Invalid GeoJSON format');

            return;
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($geoJson['features'] as $feature) {
            $properties = $feature['properties'] ?? [];
            $geometry = $feature['geometry'] ?? [];

            $geoJsonName = $properties['NAME_4'] ?? null;
            $kecamatanName = $properties['NAME_3'] ?? null;

            if (! $geoJsonName || ! $kecamatanName) {
                $this->command->warn('Skipping feature without NAME_4 or NAME_3');

                continue;
            }

            // Check if this name is in our mapping
            if (! isset($this->nameMapping[$geoJsonName])) {
                $this->command->warn("Skipping unmapped name: {$geoJsonName}");
                $skipped++;

                continue;
            }

            $dbName = $this->nameMapping[$geoJsonName];
            $kecamatanSlug = $this->kecamatanMapping[$kecamatanName] ?? null;

            if (! $kecamatanSlug) {
                $this->command->warn("Skipping unknown kecamatan: {$kecamatanName}");
                $skipped++;

                continue;
            }

            // Find kecamatan
            $kecamatan = Kecamatan::where('slug', $kecamatanSlug)->first();
            if (! $kecamatan) {
                $this->command->warn("Kecamatan not found for slug: {$kecamatanSlug}");
                $skipped++;

                continue;
            }

            // Calculate centroid from polygon coordinates
            $centroid = $this->calculateCentroid($geometry);
            $polygon = $this->formatPolygon($geometry);

            // Create or update kelurahan
            $existing = Kelurahan::where('kecamatan_id', $kecamatan->id)
                ->where('nama', $dbName)
                ->first();

            $data = [
                'kecamatan_id' => $kecamatan->id,
                'nama' => $dbName,
                'slug' => Str::slug($dbName),
                'latitude' => $centroid['lat'],
                'longitude' => $centroid['lng'],
                'polygon_geojson' => $polygon,
            ];

            if ($existing) {
                $existing->update($data);
                $updated++;
            } else {
                Kelurahan::create($data);
                $created++;
            }
        }

        $this->command->info('Kelurahan GeoJSON Seeder completed:');
        $this->command->info("  - Created: {$created}");
        $this->command->info("  - Updated: {$updated}");
        $this->command->info("  - Skipped: {$skipped}");
    }

    private function calculateCentroid(array $geometry): array
    {
        $points = $this->extractPoints($geometry);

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

            case 'Point':
                if (isset($geometry['coordinates'][0], $geometry['coordinates'][1])) {
                    $points[] = $geometry['coordinates'];
                }
                break;

            case 'LineString':
                foreach ($geometry['coordinates'] as $point) {
                    $points[] = $point;
                }
                break;
        }

        return $points;
    }

    private function formatPolygon(array $geometry): array
    {
        // Return proper GeoJSON format for the geometry
        return [
            'type' => $geometry['type'] ?? 'Polygon',
            'coordinates' => $geometry['coordinates'] ?? [],
        ];
    }
}
