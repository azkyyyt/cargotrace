<!DOCTYPE html>
<html lang="id" class="scroll-smooth bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace — Global Maritime Shipment Visibility &amp; Commodity Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .leaflet-container { background: #dbeafe; font-family: inherit; }
        .leaflet-popup-content-wrapper { border-radius: 0.5rem; border: 1px solid #cbd5e1; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12); }
        @keyframes pulseRing {
            0% { transform: scale(0.85); opacity: 0.9; }
            70% { transform: scale(1.9); opacity: 0; }
            100% { transform: scale(1.9); opacity: 0; }
        }
        .ais-pulse { animation: pulseRing 2.2s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased selection:bg-sky-600 selection:text-white" x-data="landingMaritimeHub()">

    <!-- Top Navigation Bar -->
    <header class="bg-slate-950 text-white sticky top-0 z-50 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand -->
                <a href="{{ route('landing') }}" class="flex items-center space-x-2.5">
                    <div class="bg-sky-600 text-white p-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight text-white">Cargo<span class="text-amber-400">Trace</span></span>
                        <span class="hidden sm:inline-block text-[10px] uppercase font-bold tracking-widest text-slate-400 ml-2 py-0.5 px-2 bg-slate-900 border border-slate-800 rounded">Maritime Visibility</span>
                    </div>
                </a>

                <!-- Center Section Links -->
                <nav class="hidden md:flex items-center space-x-7 text-xs font-semibold uppercase tracking-wider text-slate-300">
                    <a href="#live-map" class="hover:text-white transition">Live Sea Map</a>
                    <a href="#commodities" class="hover:text-white transition">Commodities</a>
                    <a href="#workflow" class="hover:text-white transition">Alur Sistem</a>
                    <a href="#capabilities" class="hover:text-white transition">Fitur Utama</a>
                </nav>

                <!-- Actions -> Login & Register -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('login') }}" class="text-xs sm:text-sm font-semibold text-slate-200 hover:text-white px-3 py-2 rounded-lg hover:bg-slate-900 transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center space-x-1.5 bg-sky-600 hover:bg-sky-500 text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-lg transition">
                        <span>Mulai Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SECTION: Dark Solid Command Center + Interactive Live Fleet Map -->
    <section id="live-map" class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                <!-- Left Copy & Actions -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-slate-950 border border-slate-800 text-xs font-semibold text-sky-400">
                        <span class="relative flex h-2 w-2">
                            <span class="ais-pulse absolute inline-flex h-full w-full rounded-full bg-emerald-400"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span>LIVE AIS CORRIDORS &amp; REAL-TIME PORT WEATHER</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.6rem] font-black tracking-tight text-white leading-[1.15]">
                        Platform Pelacakan Kargo Laut &amp; Perdagangan Komoditas Global.
                    </h1>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Pantau pergerakan kapal kargo lintas samudra secara langsung, pesan komoditas langsung dari pelabuhan negara asal, selesaikan pembayaran melalui Payment Gateway terintegrasi, dan kelola keterlambatan berbasis cuaca maritim aktual.
                    </p>

                    <!-- Primary CTAs to Login / Register -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center space-x-2 bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm px-6 py-3.5 rounded-lg transition">
                            <span>Masuk ke Halaman Login</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center space-x-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-100 font-semibold text-sm px-5 py-3.5 rounded-lg transition">
                            <span>Daftar Akun Customer</span>
                        </a>
                    </div>

                    <!-- Live Operational Metrics Strip -->
                    <div class="grid grid-cols-3 gap-3 pt-4 border-t border-slate-800">
                        <div class="bg-slate-950 border border-slate-800 rounded-lg p-3">
                            <div class="text-xl font-black text-white tabular-nums">{{ $stats['corridors'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Jalur Laut Aktif</div>
                        </div>
                        <div class="bg-slate-950 border border-slate-800 rounded-lg p-3">
                            <div class="text-xl font-black text-amber-400 tabular-nums">{{ $stats['ports'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Pelabuhan Dunia</div>
                        </div>
                        <div class="bg-slate-950 border border-slate-800 rounded-lg p-3">
                            <div class="text-xl font-black text-emerald-400 tabular-nums">{{ $stats['carriers'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Armada Pelayaran</div>
                        </div>
                    </div>
                </div>

                <!-- Right Interactive Live Sea Corridor Map Card -->
                <div class="lg:col-span-7">
                    <div class="bg-slate-950 border border-slate-800 rounded-xl overflow-hidden shadow-xl">
                        <!-- Top Telemetry Header -->
                        <div class="px-4 py-3 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-200">Interactive Global Sea-Lane Monitor</span>
                            </div>
                            <div class="flex items-center space-x-2 text-[11px] text-slate-400">
                                <span>Klik kapal di bawah untuk fokus rute</span>
                                <span class="px-2 py-0.5 rounded bg-slate-900 border border-slate-800 text-sky-400 font-mono" x-text="activeTelemetry.coords"></span>
                            </div>
                        </div>

                        <!-- Live Leaflet Map Canvas -->
                        <div id="landing-fleet-map" class="w-full h-[340px] sm:h-[380px] z-10"></div>

                        <!-- Interactive Vessel Selector Strip -->
                        <div class="p-3 bg-slate-950 border-t border-slate-800">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <template x-for="(v, idx) in voyages" :key="v.id">
                                    <button
                                        type="button"
                                        @click="focusVoyage(idx)"
                                        :class="selectedIdx === idx ? 'bg-slate-900 border-sky-500 ring-1 ring-sky-500' : 'bg-slate-900/50 border-slate-800 hover:border-slate-700'"
                                        class="text-left p-2.5 rounded-lg border transition flex items-center justify-between gap-2"
                                    >
                                        <div class="min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <span class="w-2 h-2 rounded-full shrink-0" :style="'background-color:' + v.color"></span>
                                                <span class="text-xs font-bold text-white truncate" x-text="v.vessel"></span>
                                            </div>
                                            <p class="text-[11px] text-slate-400 truncate mt-0.5" x-text="v.route_label"></p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="inline-block text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-950 border border-slate-800 text-slate-200 tabular-nums" x-text="v.speed_kts + ' kts'"></span>
                                            <div class="text-[10px] text-sky-400 font-semibold mt-0.5" x-text="Math.round(v.progress * 100) + '% Transit'"></div>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- LIVE COMMODITY CATALOG PREVIEW (Synced with DB Products) -->
    <section id="commodities" class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-sky-700 mb-1">Spot Maritime Commodity Index</div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Komoditas Kargo Siap Kirim dari Pelabuhan Asal</h2>
                    <p class="text-sm text-slate-600 mt-1">Setiap produk dikunci otomatis ke pelabuhan muat negara asalnya untuk menjamin keaslian rute pengapalan.</p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-slate-900 hover:text-sky-700 border border-slate-300 bg-slate-50 hover:bg-slate-100 px-4 py-2.5 rounded-lg transition shrink-0">
                    <span>Login untuk Memesan Kargo</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($products->take(4) as $product)
                    <div class="bg-white border border-slate-200 hover:border-slate-400 rounded-xl p-5 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $product->origin_country }}
                                </span>
                                <span class="text-[11px] font-mono text-slate-400">HS {{ $product->hs_code ?? '1005.90' }}</span>
                            </div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-sky-700">{{ $product->commodity_type }}</p>
                            <h3 class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $product->code }}</h3>
                            <p class="text-xs text-slate-600 mt-1">{{ $product->name }}</p>
                            <p class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100">{{ $product->grade ?? 'Export Standard Grade' }}</p>
                        </div>

                        <div class="mt-5 pt-3 border-t border-slate-200 flex items-end justify-between">
                            <div>
                                <div class="text-[10px] uppercase font-bold text-slate-400">Harga Spot FOB</div>
                                <div class="text-xl font-black text-slate-900 tabular-nums">${{ number_format((float) $product->unit_price_usd, 2) }} <span class="text-xs font-normal text-slate-500">/ MT</span></div>
                            </div>
                            <a href="{{ route('login') }}" class="text-xs font-bold text-sky-700 hover:text-sky-600">
                                Pesan &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS: 4-Step End-to-End Flow -->
    <section id="workflow" class="py-16 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-sky-700 mb-1">End-to-End Maritime Workflow</div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Alur Kerja Terintegrasi dalam Satu Platform</h2>
                <p class="text-sm text-slate-600 mt-1">Dirancang dengan pemisahan peran yang ketat antara Customer, Logistics Operator, dan System Administrator.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="w-9 h-9 rounded-lg bg-slate-900 text-white font-black text-sm flex items-center justify-center mb-4">01</div>
                    <h3 class="text-base font-bold text-slate-900">Pilih Komoditas &amp; Tujuan</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Customer memilih komoditas dan tonase (MT). Pelabuhan asal terkunci otomatis sesuai negara asal barang, lalu Customer memilih pelabuhan tujuan bongkar.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="w-9 h-9 rounded-lg bg-sky-600 text-white font-black text-sm flex items-center justify-center mb-4">02</div>
                    <h3 class="text-base font-bold text-slate-900">Payment Gateway Settlement</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Sistem menerbitkan Proforma Commercial Invoice. Setelah pembayaran diselesaikan via QRIS, Virtual Account, atau L/C, akses pelacakan kapal langsung terbuka.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white font-black text-sm flex items-center justify-center mb-4">03</div>
                    <h3 class="text-base font-bold text-slate-900">Live Sea-Lane &amp; Cuaca</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Operator memperbarui lifecycle pengiriman &amp; checkpoint kronologis. Peta Leaflet menampilkan posisi kapal di jalur laut beserta data cuaca real-time Open-Meteo.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="w-9 h-9 rounded-lg bg-amber-500 text-slate-950 font-black text-sm flex items-center justify-center mb-4">04</div>
                    <h3 class="text-base font-bold text-slate-900">Analitik, Exception &amp; Keuangan</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Deteksi keterlambatan deterministik berdasarkan threshold jam, penanganan insiden kargo, serta laporan pendapatan kotor/bersih lengkap dengan ekspor Excel (.xlsx).
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE PLATFORM CAPABILITIES -->
    <section id="capabilities" class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-sky-700 mb-1">Enterprise Engineering Architecture</div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Fitur Unggulan CargoTrace</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Jalur Pelayaran Laut Terverifikasi</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Visualisasi koridor maritim internasional di atas Leaflet.js &amp; OpenStreetMap dengan interpolasi posisi kapal berdasarkan progres pelayaran.</p>
                </div>

                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-9 h-9 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Aturan ETA, Delay &amp; Exception</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Kalkulasi otomatis durasi keterlambatan (LOW, MEDIUM, HIGH) dengan batas jam yang dapat dikonfigurasi serta pelacakan penyelesaian exception.</p>
                </div>

                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Integrasi API Eksternal Real-Time</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Terhubung langsung ke Open-Meteo Weather API, OpenStreetMap Photon/Nominatim Geocoding, dan Open Exchange Rates untuk kurs valuta asing live.</p>
                </div>

                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 text-slate-800 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Laporan Keuangan &amp; Ekspor Excel</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Rekapitulasi pendapatan kotor, biaya sewa kapal (vessel charter fee), dan pendapatan bersih yang dapat diunduh langsung ke format .xlsx dan .csv.</p>
                </div>

                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Otorisasi Multi-Peran &amp; Audit Trail</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Kontrol akses ketat di sisi server untuk Customer, Operator, dan Administrator lengkap dengan pencatatan audit log setiap perubahan data penting.</p>
                </div>

                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">REST API dengan Laravel Sanctum</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">18 endpoint JSON terstandarisasi dengan autentikasi Bearer Token, validasi status code HTTP, paginasi server-side, dan koleksi Postman siap uji.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BOTTOM CALL TO ACTION -->
    <section class="bg-slate-900 text-white py-14 border-b border-slate-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl font-black tracking-tight text-white">Siap Mengelola atau Melacak Pengiriman Kargo Anda?</h2>
                <p class="text-sm text-slate-300 mt-1">Masuk menggunakan akun Customer, Operator, atau Administrator melalui halaman login terpadu.</p>
            </div>
            <div class="flex items-center space-x-3 shrink-0">
                <a href="{{ route('login') }}" class="bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm px-6 py-3 rounded-lg transition">
                    Masuk ke Login &rarr;
                </a>
                <a href="{{ route('register') }}" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-semibold text-sm px-5 py-3 rounded-lg transition">
                    Daftar Baru
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-6 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                <strong class="text-white">CargoTrace</strong> &copy; 2026 &bull; Global Shipment Visibility &amp; Tracking Platform
            </div>
            <div>
                Built with Laravel 11, Tailwind CSS, Leaflet.js, OpenStreetMap, Open-Meteo, &amp; Chart.js
            </div>
        </div>
    </footer>

    <script>
        function landingMaritimeHub() {
            return {
                voyages: @js($showcaseVoyages),
                selectedIdx: 0,
                map: null,
                vesselMarkers: [],
                routeLines: [],
                activeTelemetry: {
                    coords: '0.00°N, 0.00°E'
                },

                init() {
                    this.$nextTick(() => {
                        this.initMap();
                    });
                },

                interpolatePoint(path, t) {
                    if (!path || path.length === 0) return [0, 0];
                    if (path.length === 1) return path[0];
                    const clamped = Math.max(0, Math.min(1, t));
                    let segs = [];
                    let total = 0;
                    for (let i = 0; i < path.length - 1; i++) {
                        const d = Math.hypot(path[i + 1][0] - path[i][0], path[i + 1][1] - path[i][1]);
                        segs.push(d);
                        total += d;
                    }
                    if (total === 0) return path[0];
                    let target = clamped * total;
                    let acc = 0;
                    for (let i = 0; i < segs.length; i++) {
                        if (acc + segs[i] >= target) {
                            const ratio = segs[i] > 0 ? (target - acc) / segs[i] : 0;
                            return [
                                path[i][0] + (path[i + 1][0] - path[i][0]) * ratio,
                                path[i][1] + (path[i + 1][1] - path[i][1]) * ratio
                            ];
                        }
                        acc += segs[i];
                    }
                    return path[path.length - 1];
                },

                formatCoords(lat, lng) {
                    const ns = lat >= 0 ? 'N' : 'S';
                    const ew = lng >= 0 ? 'E' : 'W';
                    return `${Math.abs(lat).toFixed(2)}°${ns}, ${Math.abs(lng).toFixed(2)}°${ew}`;
                },

                initMap() {
                    const el = document.getElementById('landing-fleet-map');
                    if (!el || typeof L === 'undefined') return;

                    this.map = L.map(el, {
                        center: [-4, 68],
                        zoom: 2,
                        minZoom: 2,
                        maxZoom: 7,
                        worldCopyJump: true,
                        zoomControl: true
                    });

                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                        attribution: 'Tiles &copy; Esri &mdash; OpenStreetMap'
                    }).addTo(this.map);

                    this.voyages.forEach((v, idx) => {
                        if (!v.corridor || v.corridor.length < 2) return;

                        // Origin & destination terminal dots
                        L.circleMarker(v.corridor[0], {
                            radius: 4, color: '#0f172a', weight: 1.5, fillColor: '#ffffff', fillOpacity: 1
                        }).addTo(this.map);

                        L.circleMarker(v.corridor[v.corridor.length - 1], {
                            radius: 4.5, color: '#ffffff', weight: 1.5, fillColor: v.color, fillOpacity: 1
                        }).addTo(this.map);

                        // Dashed ocean corridor arc
                        const line = L.polyline(v.corridor, {
                            color: v.color,
                            weight: idx === this.selectedIdx ? 3.5 : 2.2,
                            opacity: idx === this.selectedIdx ? 0.95 : 0.65,
                            dashArray: '7, 9'
                        }).addTo(this.map);
                        this.routeLines.push(line);

                        // Live sailing vessel marker
                        const pos = this.interpolatePoint(v.corridor, v.progress);
                        const icon = L.divIcon({
                            className: '',
                            html: `<div style="width:26px;height:26px;border-radius:9999px;background:${v.color};border:2.5px solid #ffffff;box-shadow:0 2px 8px rgba(15,23,42,0.45);display:flex;align-items:center;justify-content:center;color:#fff;">
                                    <svg style="width:13px;height:13px" viewBox="0 0 24 24" fill="currentColor"><path d="M20 21c-1.39 0-2.78-.47-4-1.32-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.38 0 2.74-.35 4-.99 2.52 1.29 5.48 1.29 8 0 1.26.65 2.62.99 4 .99h2v-2h-2zM3.95 19H4c1.6 0 3.02-.88 4-2 .98 1.12 2.4 2 4 2s3.02-.88 4-2c.98 1.12 2.4 2 4 2h.05l1.89-6.68c.08-.26.06-.54-.06-.78s-.34-.42-.6-.5L20 10.62V6c0-1.1-.9-2-2-2h-3V1H9v3H6c-1.1 0-2 .9-2 2v4.62l-1.29.42c-.26.08-.48.26-.6.5s-.15.52-.06.78L3.95 19zM6 6h12v3.97L12 8 6 9.97V6z"/></svg>
                                   </div>`,
                            iconSize: [26, 26],
                            iconAnchor: [13, 13]
                        });

                        const marker = L.marker(pos, { icon }).addTo(this.map);
                        marker.bindPopup(`<div style="font-size:12px;line-height:1.4"><strong>${v.vessel}</strong><br><span style="color:#475569">${v.cargo}</span><br><span style="color:#0284c7;font-weight:600">${v.route_label}</span></div>`);
                        marker.on('click', () => { this.focusVoyage(idx); });
                        this.vesselMarkers.push(marker);
                    });

                    this.updateTelemetryCoords();

                    // Gentle continuous vessel animation along ocean corridors
                    setInterval(() => {
                        this.voyages.forEach((v, idx) => {
                            v.progress += 0.0009;
                            if (v.progress > 0.94) v.progress = 0.14;
                            const pos = this.interpolatePoint(v.corridor, v.progress);
                            if (this.vesselMarkers[idx]) {
                                this.vesselMarkers[idx].setLatLng(pos);
                            }
                        });
                        this.updateTelemetryCoords();
                    }, 120);
                },

                updateTelemetryCoords() {
                    const active = this.voyages[this.selectedIdx];
                    if (!active) return;
                    const pos = this.interpolatePoint(active.corridor, active.progress);
                    this.activeTelemetry.coords = this.formatCoords(pos[0], pos[1]);
                },

                focusVoyage(idx) {
                    this.selectedIdx = idx;
                    const v = this.voyages[idx];
                    if (!v || !this.map) return;

                    this.routeLines.forEach((line, i) => {
                        line.setStyle({
                            weight: i === idx ? 3.8 : 2.0,
                            opacity: i === idx ? 1.0 : 0.45
                        });
                    });

                    const pos = this.interpolatePoint(v.corridor, v.progress);
                    this.map.flyTo(pos, 3, { duration: 0.9 });
                    if (this.vesselMarkers[idx]) {
                        this.vesselMarkers[idx].openPopup();
                    }
                    this.updateTelemetryCoords();
                }
            };
        }
    </script>
</body>
</html>
