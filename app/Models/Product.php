<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'commodity_type',
        'origin_country',
        'grade',
        'hs_code',
        'unit_price_usd',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_price_usd' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Ensure default commodity catalog exists when database is freshly migrated.
     */
    public static function ensureDefaults(): void
    {
        if (self::count() > 0) {
            return;
        }

        $defaults = [
            [
                'code' => 'Rice',
                'name' => 'Premium Jasmine White Rice',
                'commodity_type' => 'Grain & Rice',
                'origin_country' => 'Thailand',
                'grade' => 'Export Grade A, Broken 5% Max',
                'hs_code' => '1006.30.90',
                'unit_price_usd' => 580.00,
                'is_active' => true,
            ],
            [
                'code' => 'Wheat',
                'name' => 'Australian Prime Hard Wheat',
                'commodity_type' => 'Cereal Grain',
                'origin_country' => 'Australia',
                'grade' => 'Milling Grade 1, Protein 13.0% Min',
                'hs_code' => '1001.99.90',
                'unit_price_usd' => 275.00,
                'is_active' => true,
            ],
            [
                'code' => 'Corn',
                'name' => 'Yellow Dent Corn #2',
                'commodity_type' => 'Feed & Cereal',
                'origin_country' => 'Brazil',
                'grade' => 'US/BR No. 2 Yellow Corn, Moisture 14%',
                'hs_code' => '1005.90.90',
                'unit_price_usd' => 215.00,
                'is_active' => true,
            ],
            [
                'code' => 'Soybeans',
                'name' => 'Non-GMO Food-Grade Soybeans',
                'commodity_type' => 'Oilseed & Legume',
                'origin_country' => 'United States',
                'grade' => 'Export Grade #1, Protein 38% Min',
                'hs_code' => '1201.90.00',
                'unit_price_usd' => 445.00,
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $item) {
            self::firstOrCreate(['code' => $item['code']], $item);
        }
    }
}
