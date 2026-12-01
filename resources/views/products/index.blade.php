@extends('layouts.app')

@section('title', 'Products Catalog Management')

@section('content')
<div class="space-y-6" x-data="productCatalogManager()">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Products Catalog</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar produk yang dijual, tipe komoditas, negara asal, grade, dan harga per Metric Ton (USD). Perubahan langsung tampil di halaman Purchase Cargo.</p>
        </div>
        <button type="button" @click="openCreateModal()" class="inline-flex items-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-lg shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Produk</span>
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Produk</p>
            <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Semua item dalam katalog</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Aktif Dijual</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $stats['active'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Tampil di halaman beli Customer</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Negara Asal</p>
            <p class="text-2xl font-bold text-sky-700 mt-1 tabular-nums">{{ $stats['countries'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Variasi negara asal komoditas</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
        <form action="{{ route('products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label for="search" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Produk / Negara Asal</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Nama, kode, atau negara..." class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
            </div>
            <div>
                <label for="commodity_type" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Tipe Komoditas</label>
                <select id="commodity_type" name="commodity_type" class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-900 bg-white focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    <option value="">Semua Tipe</option>
                    @foreach($allTypes as $type)
                        <option value="{{ $type }}" {{ request('commodity_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-900 bg-white focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-md transition">Filter</button>
                @if(request()->hasAny(['search', 'commodity_type', 'status']))
                    <a href="{{ route('products.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-2 border border-slate-300 rounded-md bg-white transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-bold uppercase tracking-wider text-slate-600">Produk</th>
                        <th class="px-4 py-3 text-left font-bold uppercase tracking-wider text-slate-600">Tipe</th>
                        <th class="px-4 py-3 text-left font-bold uppercase tracking-wider text-slate-600">Negara Asal</th>
                        <th class="px-4 py-3 text-left font-bold uppercase tracking-wider text-slate-600">Grade &amp; HS Code</th>
                        <th class="px-4 py-3 text-right font-bold uppercase tracking-wider text-slate-600">Harga / MT</th>
                        <th class="px-4 py-3 text-center font-bold uppercase tracking-wider text-slate-600">Status</th>
                        <th class="px-4 py-3 text-right font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">{{ $product->code }}</div>
                                <div class="text-slate-600 mt-0.5">{{ $product->name }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium border border-slate-200">
                                    {{ $product->commodity_type }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $product->origin_country }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                <div>{{ $product->grade ?: '-' }}</div>
                                @if($product->hs_code)
                                    <div class="text-[11px] text-slate-400">HS: {{ $product->hs_code }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900 tabular-nums">
                                ${{ number_format((float) $product->unit_price_usd, 2) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form action="{{ route('products.toggle', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border transition {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <button
                                    type="button"
                                    @click="openEditModal({
                                        id: {{ $product->id }},
                                        code: @js($product->code),
                                        name: @js($product->name),
                                        commodity_type: @js($product->commodity_type),
                                        origin_country: @js($product->origin_country),
                                        grade: @js($product->grade ?? ''),
                                        hs_code: @js($product->hs_code ?? ''),
                                        unit_price_usd: {{ (float) $product->unit_price_usd }},
                                        is_active: {{ $product->is_active ? 'true' : 'false' }}
                                    })"
                                    class="inline-flex items-center px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold transition"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                Tidak ada produk yang ditemukan. Klik <strong>Tambah Produk</strong> untuk menambahkan produk baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Create / Edit Modal -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="modalOpen = false" class="bg-white rounded-xl border border-slate-200 shadow-lg w-full max-w-lg overflow-hidden">
            <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900" x-text="isEdit ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
            </div>

            <form :action="formAction" method="POST" class="p-5 space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode / Jenis Singkat <span class="text-rose-600">*</span></label>
                        <input type="text" name="code" x-model="form.code" required placeholder="cth: Rice, Coffee, Sugar" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Komoditas <span class="text-rose-600">*</span></label>
                        <input type="text" name="commodity_type" x-model="form.commodity_type" required placeholder="cth: Grain & Rice, Spices" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Produk Lengkap <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" x-model="form.name" required placeholder="cth: Premium Jasmine White Rice" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Negara Asal <span class="text-rose-600">*</span></label>
                        <input type="text" name="origin_country" x-model="form.origin_country" required placeholder="cth: Indonesia, Thailand, Brazil" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Harga per MT (USD) <span class="text-rose-600">*</span></label>
                        <input type="number" name="unit_price_usd" x-model="form.unit_price_usd" required min="1" step="0.01" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm tabular-nums focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Grade / Spesifikasi</label>
                        <input type="text" name="grade" x-model="form.grade" placeholder="cth: Export Grade A" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">HS Code</label>
                        <input type="text" name="hs_code" x-model="form.hs_code" placeholder="cth: 1006.30.90" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-700 focus:ring-1 focus:ring-sky-700 outline-none">
                    </div>
                </div>

                <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer pt-1">
                    <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    <span>Tampilkan produk ini di halaman Purchase Cargo (Aktif Dijual)</span>
                </label>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end space-x-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 border border-slate-300 rounded-md bg-white transition">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-md transition" x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Produk'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function productCatalogManager() {
        return {
            modalOpen: false,
            isEdit: false,
            formAction: @js(route('products.store')),
            form: {
                code: '',
                name: '',
                commodity_type: 'Grain & Rice',
                origin_country: 'Indonesia',
                grade: '',
                hs_code: '',
                unit_price_usd: 250,
                is_active: true,
            },
            openCreateModal() {
                this.isEdit = false;
                this.formAction = @js(route('products.store'));
                this.form = {
                    code: '',
                    name: '',
                    commodity_type: 'Grain & Rice',
                    origin_country: 'Indonesia',
                    grade: '',
                    hs_code: '',
                    unit_price_usd: 250,
                    is_active: true,
                };
                this.modalOpen = true;
            },
            openEditModal(item) {
                this.isEdit = true;
                this.formAction = @js(url('/products')) + '/' + item.id;
                this.form = { ...item };
                this.modalOpen = true;
            }
        };
    }
</script>
@endsection
