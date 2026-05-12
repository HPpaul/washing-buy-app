<?php

namespace App\Support;

use InvalidArgumentException;

class WashingBayPricing
{
    public const MATRIX = [
        'small' => [
            'basic' => 2000,
            'special' => 3500,
            'vip' => 9000,
        ],
        'medium' => [
            'basic' => 5000,
            'special' => 7000,
            'vip' => 12000,
        ],
        'big' => [
            'basic' => 8000,
            'special' => 12000,
            'vip' => 15000,
        ],
        'long' => [
            'basic' => 8000,
            'special' => 12000,
            'vip' => 15000,
        ],
    ];

    public static function calculate(string $vehicleSize, string $packageName): int
    {
        $size = strtolower(trim($vehicleSize));
        $package = strtolower(trim($packageName));

        if (! isset(self::MATRIX[$size][$package])) {
            throw new InvalidArgumentException("Unsupported pricing combination: {$vehicleSize} / {$packageName}");
        }

        return self::MATRIX[$size][$package];
    }

    public static function packageNames(): array
    {
        return ['basic', 'special', 'vip'];
    }

    public static function sizeNames(): array
    {
        return ['small', 'medium', 'big', 'long'];
    }
}
