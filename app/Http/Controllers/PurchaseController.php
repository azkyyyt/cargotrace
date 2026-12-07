<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Product;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
{
    public const COMMODITY_CATALOG = [
        'Rice' => [
            'name' => 'Premium Jasmine White Rice',
            'grade' => 'Export Grade A, Broken 5% Max',
            'hs_code' => '1006.30.90',
            'unit_price' => 580.00,
            'origin_hint' => 'Laem Chabang / Southeast Asia',
        ],
        'Wheat' => [
            'name' => 'Australian Prime Hard Wheat',
            'grade' => 'Milling Grade 1, Protein 13.0% Min',
            'hs_code' => '1001.99.90',
            'unit_price' => 275.00,
            'origin_hint' => 'Fremantle / Western Australia',
        ],
        'Corn' => [
            'name' => 'Yellow Dent Corn #2',
            'grade' => 'US/BR No. 2 Yellow Corn, Moisture 14%',
            'hs_code' => '1005.90.90',
            'unit_price' => 215.00,
            'origin_hint' => 'Santos / Americas',
        ],
        'Soybeans' => [
            'name' => 'Non-GMO Food-Grade Soybeans',
            'grade' => 'Export Grade #1, Protein 38% Min',
            'hs_code' => '1201.90.00',
            'unit_price' => 445.00,
            'origin_hint' => 'South Louisiana / Qingdao',
        ],
    ];

    public const FREIGHT_RATE_PER_MT = 45.00;
    public const VESSEL_FEE_PER_MT = 28.00;

    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * Display the customer commodity procurement catalog & order composer.
     */
    public function index()
    {
        Product::ensureDefaults();

        $user = Auth::user();
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $ports = Location::orderBy('country')->orderBy('name')->get();

        $activeProducts = Product::where('is_active', true)->orderBy('id')->get();
        $catalog = [];
        foreach ($activeProducts as $product) {
            $matchedPort = $this->resolveOriginPort($product->origin_country, $ports);
            $catalog[$product->code] = [
                'name' => $product->name,
                'commodity_type' => $product->commodity_type,
                'origin_country' => $product->origin_country,
                'origin_id' => $matchedPort?->id,
                'origin_label' => $matchedPort
                    ? "{$matchedPort->code} — {$matchedPort->name} ({$matchedPort->country})"
                    : "{$product->origin_country} (Port belum terdaftar)",
                'origin_locked' => $matchedPort !== null,
                'grade' => $product->grade ?? 'Standard Export Grade',
                'hs_code' => $product->hs_code ?? '1005.90.00',
                'unit_price' => (float) $product->unit_price_usd,
                'origin_hint' => $product->origin_country,
            ];
        }

        if (empty($catalog)) {
            $catalog = self::COMMODITY_CATALOG;
        }

        $pendingOrders = Shipment::with(['origin', 'destination', 'carrier'])
            ->where('customer_id', $user->id)
            ->where('payment_status', '!=', 'PAID')
            ->latest()
            ->take(5)
            ->get();

        return view('shop.index', [
            'catalog' => $catalog,
            'freightRate' => self::FREIGHT_RATE_PER_MT,
            'carriers' => $carriers,
            'ports' => $ports,
            'pendingOrders' => $pendingOrders,
        ]);
    }

    /**
     * Register a new customer commodity order with PENDING payment status,
     * then redirect to the Payment Gateway checkout.
     */
    public function store(Request $request)
    {
        Product::ensureDefaults();
        $allowedCodes = Product::where('is_active', true)->pluck('code')->toArray();

        $validated = $request->validate([
            'cargo_type' => ['required', 'string', 'max:40', Rule::in($allowedCodes)],
            'weight' => 'required|numeric|min:10|max:250000',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id',
            'grade_specification' => 'nullable|string|max:255',
            'payment_method' => 'nullable|in:QRIS_REALTIME,VIRTUAL_ACCOUNT,LETTER_OF_CREDIT',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Enforce locked origin port matching the product's origin country
        $product = Product::where('code', $validated['cargo_type'])->first();
        if ($product) {
            $lockedPort = $this->resolveOriginPort($product->origin_country, Location::all());
            if ($lockedPort) {
                $validated['origin_id'] = $lockedPort->id;
            }
        }

        if ((int) $validated['destination_id'] === (int) $validated['origin_id']) {
            return back()->withInput()->withErrors([
                'destination_id' => 'Port of Discharge (Destination) must be different from the product origin port.',
            ]);
        }

        $shipment = $this->shipmentService->createGrainBooking($validated, Auth::user());

        return redirect()
            ->route('shipments.payment', $shipment->id)
            ->with('success', "Purchase order {$shipment->shipment_number} created. Complete payment below to unlock vessel tracking.");
    }

    /**
     * Show the Payment Gateway checkout page for a customer's unpaid order.
     */
    public function showPayment(int $id)
    {
        $shipment = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'items'])
            ->findOrFail($id);

        if ((int) $shipment->customer_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized. You can only pay for your own purchase orders.');
        }

        if ($shipment->isPaid()) {
            return redirect()
                ->route('shipments.show', $shipment->id)
                ->with('success', "Payment for {$shipment->shipment_number} is already settled. Live vessel tracking is active.");
        }

        return view('shop.payment', [
            'shipment' => $shipment,
        ]);
    }

    /**
     * Settle payment via the simulated Payment Gateway and unlock live vessel tracking.
     */
    public function processPayment(Request $request, int $id)
    {
        $shipment = Shipment::findOrFail($id);

        if ((int) $shipment->customer_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized. You can only settle your own purchase orders.');
        }

        if ($shipment->isPaid()) {
            return redirect()
                ->route('shipments.show', $shipment->id)
                ->with('success', "Order {$shipment->shipment_number} is already settled.");
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:QRIS_REALTIME,VIRTUAL_ACCOUNT,LETTER_OF_CREDIT',
        ]);

        $settled = $this->shipmentService->processSimulatedPayment(
            $shipment,
            $validated['payment_method'],
            Auth::user()
        );

        return redirect()
            ->route('shipments.show', $settled->id)
            ->with('success', "Payment settled ({$settled->payment_reference}). Vessel allocation confirmed and live maritime tracking is now unlocked.");
    }

    /**
     * Resolve the fixed loading port that matches the commodity's origin country.
     */
    private function resolveOriginPort(string $originCountry, $ports): ?Location
    {
        $needle = strtolower(trim($originCountry));
        if ($needle === '') {
            return null;
        }

        // 1. Exact country match
        foreach ($ports as $port) {
            if (strtolower(trim($port->country)) === $needle) {
                return $port;
            }
        }

        // 2. Partial match (e.g. "Indonesia (Aceh)" vs "Indonesia")
        foreach ($ports as $port) {
            $portCountry = strtolower(trim($port->country));
            if ($portCountry !== '' && (str_contains($needle, $portCountry) || str_contains($portCountry, $needle))) {
                return $port;
            }
        }

        return null;
    }
}
