<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display the Product Catalog CRUD Dashboard (Admin & Operator).
     */
    public function index(Request $request)
    {
        Product::ensureDefaults();

        $query = Product::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('commodity_type', 'like', "%{$search}%")
                  ->orWhere('origin_country', 'like', "%{$search}%");
            });
        }

        if ($request->filled('commodity_type')) {
            $query->where('commodity_type', $request->commodity_type);
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->orderBy('id', 'desc')->paginate(12)->withQueryString();

        $allTypes = Product::select('commodity_type')->distinct()->orderBy('commodity_type')->pluck('commodity_type');
        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'countries' => Product::select('origin_country')->distinct()->count(),
        ];

        return view('products.index', compact('products', 'allTypes', 'stats'));
    }

    /**
     * Store a new sellable commodity product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:products,code'],
            'name' => ['required', 'string', 'max:150'],
            'commodity_type' => ['required', 'string', 'max:80'],
            'origin_country' => ['required', 'string', 'max:100'],
            'grade' => ['nullable', 'string', 'max:150'],
            'hs_code' => ['nullable', 'string', 'max:50'],
            'unit_price_usd' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product = Product::create([
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'commodity_type' => trim($validated['commodity_type']),
            'origin_country' => trim($validated['origin_country']),
            'grade' => $validated['grade'] ? trim($validated['grade']) : null,
            'hs_code' => $validated['hs_code'] ? trim($validated['hs_code']) : null,
            'unit_price_usd' => (float) $validated['unit_price_usd'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditService::log('PRODUCT_CREATED', $product, null, $product->toArray(), Auth::user());

        return redirect()->route('products.index')->with('success', "Produk \"{$product->name}\" ({$product->code}) berhasil ditambahkan ke katalog.");
    }

    /**
     * Update an existing product's name, type, origin country, price, or grade.
     */
    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $oldValues = $product->toArray();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', "unique:products,code,{$product->id}"],
            'name' => ['required', 'string', 'max:150'],
            'commodity_type' => ['required', 'string', 'max:80'],
            'origin_country' => ['required', 'string', 'max:100'],
            'grade' => ['nullable', 'string', 'max:150'],
            'hs_code' => ['nullable', 'string', 'max:50'],
            'unit_price_usd' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->update([
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'commodity_type' => trim($validated['commodity_type']),
            'origin_country' => trim($validated['origin_country']),
            'grade' => $validated['grade'] ? trim($validated['grade']) : null,
            'hs_code' => $validated['hs_code'] ? trim($validated['hs_code']) : null,
            'unit_price_usd' => (float) $validated['unit_price_usd'],
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditService::log('PRODUCT_UPDATED', $product, $oldValues, $product->fresh()->toArray(), Auth::user());

        return redirect()->route('products.index')->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    /**
     * Quick toggle active/inactive availability on customer shop.
     */
    public function toggle(int $id)
    {
        $product = Product::findOrFail($id);
        $old = ['is_active' => $product->is_active];
        $product->update(['is_active' => !$product->is_active]);

        AuditService::log('PRODUCT_TOGGLED', $product, $old, ['is_active' => $product->is_active], Auth::user());

        $label = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('products.index')->with('success', "Produk \"{$product->name}\" {$label}.");
    }

    /**
     * Delete a product from the catalog.
     */
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $oldValues = $product->toArray();
        $name = $product->name;

        $product->delete();

        AuditService::log('PRODUCT_DELETED', $product, $oldValues, null, Auth::user());

        return redirect()->route('products.index')->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }
}
