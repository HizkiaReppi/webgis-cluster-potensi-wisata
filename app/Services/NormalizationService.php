<?php

namespace App\Services;

class NormalizationService
{
    /**
     * Normalize data using Min-Max scaling to [0, 1] range.
     *
     * @param  array<int, array<string, float>>  $data
     * @param  array<string>  $columns
     * @return array<int, array<string, float>>
     */
    public function minMaxNormalize(array $data, array $columns = ['njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan']): array
    {
        if (empty($data)) {
            return $data;
        }

        // Calculate min and max for each column
        $stats = [];
        foreach ($columns as $column) {
            $values = array_column($data, $column);
            $stats[$column] = [
                'min' => min($values),
                'max' => max($values),
            ];
        }

        // Normalize each record
        $normalized = [];
        foreach ($data as $index => $record) {
            $normalized[$index] = $record;

            foreach ($columns as $column) {
                $min = $stats[$column]['min'];
                $max = $stats[$column]['max'];

                // Avoid division by zero
                if ($max - $min == 0) {
                    $normalized[$index][$column.'_normalized'] = 0.5;
                } else {
                    $normalized[$index][$column.'_normalized'] =
                        ($record[$column] - $min) / ($max - $min);
                }
            }
        }

        return $normalized;
    }

    /**
     * Get statistics for normalization reference.
     *
     * @param  array<int, array<string, float>>  $data
     * @param  array<string>  $columns
     * @return array<string, array{min: float, max: float}>
     */
    public function getStats(array $data, array $columns = ['njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan']): array
    {
        $stats = [];
        foreach ($columns as $column) {
            $values = array_column($data, $column);
            $stats[$column] = [
                'min' => min($values),
                'max' => max($values),
            ];
        }

        return $stats;
    }

    /**
     * Denormalize a value back to original scale.
     */
    public function denormalize(float $value, float $min, float $max): float
    {
        return $value * ($max - $min) + $min;
    }
}
