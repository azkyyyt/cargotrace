<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Product;
use App\Models\Shipment;
use App\Services\SeaRouteService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class LandingController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $products = collect();
        $stats = [
            'corridors' => 7,
            'ports' => 9,
            'carriers' => 6,
            'shipments' => 5,
        ];

        try {
            if (Schema::hasTable('products')) {
                Product::ensureDefaults();
                $products = Product::where('is_active', true)->orderBy('id')->take(8)->get();
            }
            if (Schema::hasTable('locations')) {
                $portCount = Location::count();
                if ($portCount > 0) {
                    $stats['ports'] = $portCount;
                }
            }
            if (Schema::hasTable('carriers')) {
                $carrierCount = Carrier::where('is_active', true)->count();
                if ($carrierCount > 0) {
                    $stats['carriers'] = $carrierCount;
                }
            }
            if (Schema::hasTable('shipments')) {
                $shipmentCount = Shipment::count();
                if ($shipmentCount > 0) {
                    $stats['shipments'] = $shipmentCount;
                }
            }
        } catch (\Throwable $e) {
            // Safe fallback if database is still initializing
        }

        if ($products->isEmpty()) {
            $products = collect([
                (object) ['code' => 'Rice', 'name' => 'Premium Jasmine White Rice', 'commodity_type' => 'Grain & Rice', 'origin_country' => 'Thailand', 'grade' => 'Export Grade A, Broken 5% Max', 'hs_code' => '1006.30.90', 'unit_price_usd' => 580.00],
                (object) ['code' => 'Wheat', 'name' => 'Australian Prime Hard Wheat', 'commodity_type' => 'Cereal Grain', 'origin_country' => 'Australia', 'grade' => 'Milling Grade 1, Protein 13.0% Min', 'hs_code' => '1001.99.90', 'unit_price_usd' => 275.00],
                (object) ['code' => 'Corn', 'name' => 'Yellow Dent Corn #2', 'commodity_type' => 'Feed & Cereal', 'origin_country' => 'Brazil', 'grade' => 'US/BR No. 2 Yellow Corn, Moisture 14%', 'hs_code' => '1005.90.90', 'unit_price_usd' => 215.00],
                (object) ['code' => 'Soybeans', 'name' => 'Non-GMO Food-Grade Soybeans', 'commodity_type' => 'Oilseed & Legume', 'origin_country' => 'United States', 'grade' => 'Export Grade #1, Protein 38% Min', 'hs_code' => '1201.90.00', 'unit_price_usd' => 445.00],
            ]);
        }

        $showcaseVoyages = [
            [
                'id' => 'CT-2026-CRN01',
                'vessel' => 'MV Maersk South Atlantic',
                'cargo' => 'Yellow Corn (28,000 MT)',
                'route_label' => 'Santos, Brazil → Jakarta, Indonesia',
                'speed_kts' => 14.6,
                'progress' => 0.46,
                'color' => '#0284c7',
                'status' => 'IN TRANSIT',
                'corridor' => array_map(fn ($p) => [$p[0], $p[1]], SeaRouteService::getRoute('BRSSZ', 'IDTPP')),
            ],
            [
                'id' => 'CT-2026-WHT02',
                'vessel' => 'MSC Kwinana Voyager',
                'cargo' => 'Prime Hard Wheat (32,500 MT)',
                'route_label' => 'Fremantle, Australia → Jakarta, Indonesia',
                'speed_kts' => 15.2,
                'progress' => 0.58,
                'color' => '#10b981',
                'status' => 'ON SCHEDULE',
                'corridor' => array_map(fn ($p) => [$p[0], $p[1]], SeaRouteService::getRoute('AUFRE', 'IDTPP')),
            ],
            [
                'id' => 'CT-2026-SOY03',
                'vessel' => 'Evergreen Gulf Pioneer',
                'cargo' => 'Food-Grade Soybeans (41,000 MT)',
                'route_label' => 'New Orleans, USA → Qingdao, China',
                'speed_kts' => 13.9,
                'progress' => 0.64,
                'color' => '#f59e0b',
                'status' => 'SUEZ — MALACCA',
                'corridor' => array_map(fn ($p) => [$p[0], $p[1]], SeaRouteService::getRoute('USMSY', 'CNTAO')),
            ],
            [
                'id' => 'CT-2026-RIC04',
                'vessel' => 'CMA CGM Siam Carrier',
                'cargo' => 'Jasmine White Rice (18,000 MT)',
                'route_label' => 'Laem Chabang, Thailand → Surabaya, Indonesia',
                'speed_kts' => 14.1,
                'progress' => 0.52,
                'color' => '#38bdf8',
                'status' => 'KARIMATA STRAIT',
                'corridor' => array_map(fn ($p) => [$p[0], $p[1]], SeaRouteService::getRoute('THBKK', 'IDSUB')),
            ],
        ];

        return view('landing', compact('products', 'stats', 'showcaseVoyages'));
    }
}
