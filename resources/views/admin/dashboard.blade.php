{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.master')

@section('title', 'Admin Dashboard')

@push('styles')
    {{-- Chart.js CDN — letakkan di sini jika belum ada di layouts/master.blade.php --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <style>
        body           { background:#f0f2f5; font-family:'Segoe UI',sans-serif; }
        .sidebar       { width:240px; min-height:100vh; background:#1a3c5e; position:fixed; top:0; left:0; }
        .sidebar-brand { padding:1.5rem 1.25rem; border-bottom:1px solid rgba(255,255,255,.1); }
        .sidebar-brand span { font-size:1.1rem; font-weight:700; color:#fff; }
        .sidebar-nav a { display:flex; align-items:center; gap:.75rem; padding:.65rem 1.25rem;
                         color:rgba(255,255,255,.7); text-decoration:none; font-size:.9rem; transition:.2s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background:rgba(255,255,255,.1); color:#fff; }
        .main-content  { margin-left:240px; padding:2rem; }
        .topbar        { background:#fff; padding:.9rem 1.5rem; border-radius:.5rem;
                         box-shadow:0 1px 4px rgba(0,0,0,.06); margin-bottom:1.75rem;
                         display:flex; justify-content:space-between; align-items:center; }

        /* ── Filter Bar ── */
        .filter-bar    { background:#fff; border-radius:.6rem; padding:1.1rem 1.5rem;
                         box-shadow:0 1px 4px rgba(0,0,0,.06); margin-bottom:1.75rem; }
        .filter-bar .form-label  { font-size:.75rem; font-weight:600; text-transform:uppercase;
                                   letter-spacing:.04em; color:#6c757d; margin-bottom:.3rem; }
        .period-btn    { border:1.5px solid #dee2e6; background:#fff; color:#495057;
                         padding:.35rem .9rem; border-radius:.4rem; font-size:.85rem;
                         cursor:pointer; transition:.15s; }
        .period-btn:hover    { border-color:#1a3c5e; color:#1a3c5e; }
        .period-btn.active   { background:#1a3c5e; border-color:#1a3c5e; color:#fff; font-weight:600; }
        .filter-divider      { width:1px; background:#dee2e6; margin:0 .5rem; align-self:stretch; }

        /* ── Cards ── */
        .card-stat     { background:#fff; border-radius:.6rem; padding:1.4rem 1.5rem;
                         box-shadow:0 1px 4px rgba(0,0,0,.06); border:none; }
        .card-stat .icon { width:48px; height:48px; border-radius:.5rem;
                           display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
        .card-stat .value { font-size:1.5rem; font-weight:700; color:#1a3c5e; }
        .card-stat .label { font-size:.8rem; color:#6c757d; margin-top:.2rem; }
        .card-stat .delta { font-size:.75rem; margin-top:.3rem; }

        /* ── Section cards ── */
        .section-card  { background:#fff; border-radius:.6rem; padding:1.5rem;
                         box-shadow:0 1px 4px rgba(0,0,0,.06); margin-bottom:1.75rem; }
        .section-title { font-size:1rem; font-weight:700; color:#1a3c5e;
                         padding-bottom:.75rem; margin-bottom:1rem;
                         border-bottom:2px solid #e9ecef; display:flex; align-items:center; gap:.5rem; }
        .table         { font-size:.875rem; }
        .table thead th { background:#1a3c5e; color:#fff; font-weight:600; font-size:.8rem;
                          text-transform:uppercase; letter-spacing:.04em; border:none; padding:.75rem 1rem; }
        .table tbody tr:hover { background:#f8f9ff; }
        .table td      { padding:.7rem 1rem; vertical-align:middle; border-color:#f0f2f5; }
        .badge-rank    { width:26px; height:26px; border-radius:50%; display:inline-flex;
                         align-items:center; justify-content:center; font-size:.75rem; font-weight:700; }
        .rank-1 { background:#FFD700; color:#7a6000; }
        .rank-2 { background:#C0C0C0; color:#555; }
        .rank-3 { background:#CD7F32; color:#fff; }
        .rank-n { background:#e9ecef; color:#555; }
        .stars  { color:#f4a820; font-size:.85rem; }
        .bar-wrap { height:6px; border-radius:3px; background:#e9ecef; }
        .bar-fill { height:100%; border-radius:3px; background:linear-gradient(90deg,#1a3c5e,#2e86c1); }
        .rev-bar  { height:8px; border-radius:4px; background:#e9ecef; min-width:80px; }
        .rev-fill { height:100%; border-radius:4px; }
        .donut {
            width: 140px; height: 140px; border-radius: 50%;
            margin: 0 auto;
            display: flex; align-items: center; justify-content: center;
        }
        .donut-inner {
            width: 90px; height: 90px; border-radius: 50%; background: #fff;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .donut-inner .total { font-size: 1.3rem; font-weight: 700; color: #1a3c5e; }
        .donut-inner .label { font-size: .65rem; color: #6c757d; text-transform: uppercase; }
        #customRange { display:none; }

        /* ── Chart section ── */
        .chart-mini-stat { text-align:center; padding:.5rem; }
        .chart-mini-stat .cval { font-size:1rem; font-weight:700; }
        .chart-mini-stat .clbl { font-size:.7rem; color:#6c757d; margin-top:.15rem; }
        .toggle-btn { border:1.5px solid #dee2e6; background:#fff; color:#495057;
                      padding:.25rem .75rem; border-radius:.4rem; font-size:.78rem;
                      cursor:pointer; transition:.15s; }
        .toggle-btn:hover  { border-color:#1a3c5e; color:#1a3c5e; }
        .toggle-btn.active { background:#1a3c5e; border-color:#1a3c5e; color:#fff; }
    </style>
@endpush

@section('content')

<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <div>
            <h5 class="mb-0 fw-bold" style="color:#1a3c5e">Dashboard Laporan</h5>
            <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <small class="text-muted">
                {{ $startDate->format('d M Y') }} – {{ $endDate->format('d M Y') }}
            </small>
            <span class="badge bg-success">● Live</span>
        </div>
    </div>

    {{-- ── FILTER BAR ──────────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('admin.dashboard') }}" id="filterForm">
        <div class="filter-bar">
            <div class="d-flex flex-wrap align-items-end gap-3">

                {{-- Period buttons --}}
                <div>
                    <div class="form-label">Periode</div>
                    <div class="d-flex gap-1" id="periodBtns">
                        @foreach (['7' => '7 Hari', '30' => '30 Hari', '90' => '90 Hari', 'custom' => 'Custom'] as $val => $label)
                            <button type="button"
                                    class="period-btn {{ $period === $val ? 'active' : '' }}"
                                    data-period="{{ $val }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="period" id="periodInput" value="{{ $period }}">
                </div>

                {{-- Custom range --}}
                <div id="customRange" class="d-flex gap-2 align-items-end">
                    <div>
                        <div class="form-label">Dari</div>
                        <input type="date" name="start_date" class="form-control form-control-sm"
                               value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
                    </div>
                    <div>
                        <div class="form-label">Sampai</div>
                        <input type="date" name="end_date" class="form-control form-control-sm"
                               value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="filter-divider"></div>

                {{-- Filter Kategori --}}
                <div>
                    <div class="form-label">Kategori</div>
                    <select name="category_id" class="form-select form-select-sm" style="min-width:160px">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ $categoryFilter == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status --}}
                <div>
                    <div class="form-label">Status Order</div>
                    <select name="status" class="form-select form-select-sm" style="min-width:150px">
                        <option value="all" {{ $statusFilter === 'all' || !$statusFilter ? 'selected' : '' }}>
                            Semua (non-cancelled)
                        </option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" {{ $statusFilter === $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-divider"></div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-funnel-fill me-1"></i> Terapkan
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

            </div>

            {{-- Active filter badges --}}
            @if (request()->hasAny(['period','category_id','status','start_date','end_date']))
            <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                <small class="text-muted align-self-center">Filter aktif:</small>

                @if ($period !== '30')
                <span class="badge rounded-pill" style="background:#e8f4fd; color:#1a6fad">
                    <i class="bi bi-calendar3"></i>
                    {{ $period === 'custom'
                        ? $startDate->format('d M').' – '.$endDate->format('d M Y')
                        : $period.' hari terakhir' }}
                </span>
                @endif

                @if ($categoryFilter)
                <span class="badge rounded-pill" style="background:#eafaf1; color:#1a7a4a">
                    <i class="bi bi-tag"></i>
                    {{ $categories->firstWhere('id', $categoryFilter)?->name }}
                </span>
                @endif

                @if ($statusFilter && $statusFilter !== 'all')
                <span class="badge rounded-pill" style="background:#fef9e7; color:#b7950b">
                    <i class="bi bi-circle-fill" style="font-size:.5rem"></i>
                    {{ ucfirst($statusFilter) }}
                </span>
                @endif
            </div>
            @endif
        </div>
    </form>

    {{-- ── SUMMARY CARDS ───────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['label'=>'Total Revenue',  'value'=>'Rp '.number_format($summary['total_revenue'],0,',','.'),
                 'icon'=>'bi-currency-dollar','bg'=>'#e8f4fd','color'=>'#1a6fad'],
                ['label'=>'Total Order',    'value'=>number_format($summary['total_orders'],0,',','.'),
                 'icon'=>'bi-cart-check',   'bg'=>'#eafaf1','color'=>'#1a7a4a'],
                ['label'=>'Produk Aktif',   'value'=>number_format($summary['total_products'],0,',','.'),
                 'icon'=>'bi-box-seam',     'bg'=>'#fef9e7','color'=>'#b7950b'],
                ['label'=>'User Bertransaksi','value'=>number_format($summary['total_users'],0,',','.'),
                 'icon'=>'bi-people-fill',  'bg'=>'#fdf2f8','color'=>'#8e44ad'],
            ];
        @endphp
        @foreach ($cards as $card)
        <div class="col-sm-6 col-xl-3">
            <div class="card-stat d-flex align-items-center gap-3">
                <div class="icon" style="background:{{ $card['bg'] }};color:{{ $card['color'] }}">
                    <i class="bi {{ $card['icon'] }}"></i>
                </div>
                <div>
                    <div class="value">{{ $card['value'] }}</div>
                    <div class="label">{{ $card['label'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- ── [BARU] TREN REVENUE HARIAN ──────────────────────────────────── --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-title">
            <i class="bi bi-graph-up-arrow text-success"></i>
            Tren Revenue Harian
            {{-- Toggle: Revenue / Order --}}
            <div class="d-flex gap-1 ms-3">
                <button class="toggle-btn active" id="toggleRevenue" onclick="switchChart('revenue')">
                    Revenue
                </button>
                <button class="toggle-btn" id="toggleOrders" onclick="switchChart('orders')">
                    Jumlah Order
                </button>
                <button class="toggle-btn" id="toggleBoth" onclick="switchChart('both')">
                    Keduanya
                </button>
            </div>
            <span class="badge bg-success ms-auto" style="font-size:.7rem">
                {{ $period === 'custom'
                    ? $startDate->format('d M').' – '.$endDate->format('d M Y')
                    : $period.' Hari Terakhir' }}
            </span>
        </div>

        @if($revenueByDate->isEmpty())
            <p class="text-muted text-center py-4">
                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                Tidak ada data transaksi untuk periode dan filter ini.
            </p>
        @else
        {{-- Mini stats row --}}
        @php
            $peakDay    = $revenueByDate->sortByDesc('daily_revenue')->first();
            $lowestDay  = $revenueByDate->sortBy('daily_revenue')->first();
            $avgRevenue = $revenueByDate->avg('daily_revenue');
            $avgOrders  = $revenueByDate->avg('daily_orders');
            $totalDays  = $revenueByDate->count();
        @endphp
        <div class="row g-2 mb-3">
            <div class="col-6 col-md-3">
                <div class="chart-mini-stat rounded" style="background:#eafaf1">
                    <div class="cval" style="color:#1a7a4a">
                        Rp {{ number_format($peakDay->daily_revenue, 0, ',', '.') }}
                    </div>
                    <div class="clbl">
                        <i class="bi bi-arrow-up-circle-fill text-success"></i>
                        Hari Terbaik — {{ \Carbon\Carbon::parse($peakDay->order_date)->translatedFormat('d M Y') }}
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="chart-mini-stat rounded" style="background:#e8f4fd">
                    <div class="cval" style="color:#1a6fad">
                        Rp {{ number_format($avgRevenue, 0, ',', '.') }}
                    </div>
                    <div class="clbl">
                        <i class="bi bi-bar-chart-line"></i>
                        Rata-rata Revenue/Hari
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="chart-mini-stat rounded" style="background:#fef9e7">
                    <div class="cval" style="color:#b7950b">
                        {{ round($avgOrders, 1) }} order
                    </div>
                    <div class="clbl">
                        <i class="bi bi-cart3"></i>
                        Rata-rata Order/Hari
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="chart-mini-stat rounded" style="background:#fdf2f8">
                    <div class="cval" style="color:#8e44ad">{{ $totalDays }} hari</div>
                    <div class="clbl">
                        <i class="bi bi-calendar-check"></i>
                        Hari Ada Transaksi
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart canvas --}}
        <div style="position:relative; height:300px">
            <canvas id="revenueChart"></canvas>
        </div>
        @endif
    </div>
    {{-- ── END TREN REVENUE HARIAN ──────────────────────────────────────── --}}

    {{-- ── ROW 1: Top Produk + Revenue Kategori ───────────────────────── --}}
    <div class="row g-4">

        {{-- 1. Top 10 Produk --}}
        <div class="col-xl-7">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-trophy-fill text-warning"></i>
                    Top 10 Produk Terlaris
                    @if($categoryFilter)
                        <span class="badge ms-1" style="background:#eafaf1;color:#1a7a4a;font-size:.7rem">
                            {{ $categories->firstWhere('id',$categoryFilter)?->name }}
                        </span>
                    @endif
                </div>
                @if($topProducts->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <table class="table table-borderless mb-0">
                    <thead>
                        <tr>
                            <th>#</th><th>Produk</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Revenue</th>
                            <th>Bar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $maxQty = $topProducts->max('total_qty') ?: 1; @endphp
                        @foreach ($topProducts as $i => $p)
                        <tr>
                            <td>
                                @php $rc = match($i){0=>'rank-1',1=>'rank-2',2=>'rank-3',default=>'rank-n'}; @endphp
                                <span class="badge-rank {{ $rc }}">{{ $i+1 }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color:#1a3c5e">{{ $p->name }}</div>
                                <small class="text-muted">{{ $p->category_name }} · {{ $p->total_orders }} order</small>
                            </td>
                            <td class="text-end fw-semibold">{{ number_format($p->total_qty) }}</td>
                            <td class="text-end text-success fw-semibold">
                                Rp {{ number_format($p->total_revenue,0,',','.') }}
                            </td>
                            <td style="width:90px">
                                <div class="bar-wrap">
                                    <div class="bar-fill"
                                         style="width:{{ round(($p->total_qty/$maxQty)*100) }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- 2. Revenue per Kategori --}}
        <div class="col-xl-5">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-pie-chart-fill text-primary"></i>
                    Revenue per Kategori
                    <span class="badge bg-primary ms-auto" style="font-size:.7rem">
                        {{ $period === 'custom'
                            ? $startDate->format('d M').' – '.$endDate->format('d M')
                            : $period.' Hari' }}
                    </span>
                </div>
                @if($revenueByCategory->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                @php
                    $maxRev   = $revenueByCategory->max('total_revenue') ?: 1;
                    $totalRev = $revenueByCategory->sum('total_revenue');
                    $palette  = ['#1a3c5e','#2e86c1','#117a65','#b7950b','#8e44ad','#c0392b','#d35400'];
                @endphp
                @php
                    $posPercent = $sentiment['positif']['percent'];
                    $neuPercent = $sentiment['netral']['percent'];
                    $negPercent = $sentiment['negatif']['percent'];

                    $posDeg = $posPercent * 3.6;
                    $neuDeg = $posDeg + ($neuPercent * 3.6);
                @endphp

                <div class="donut mb-4" style="background: conic-gradient(
                    #1a7a4a 0deg {{ $posDeg }}deg,
                    #b7950b {{ $posDeg }}deg {{ $neuDeg }}deg,
                    #c0392b {{ $neuDeg }}deg 360deg
                )">
                    <div class="donut-inner">
                        <div class="total">{{ $totalReviews }}</div>
                        <div class="label">Review</div>
                    </div>
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach ($revenueByCategory as $i => $cat)
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold" style="font-size:.875rem">{{ $cat->category_name }}</span>
                            <span class="fw-semibold" style="color:{{ $palette[$i % 7] }}">
                                Rp {{ number_format($cat->total_revenue,0,',','.') }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rev-bar flex-grow-1">
                                <div class="rev-fill"
                                     style="width:{{ round(($cat->total_revenue/$maxRev)*100) }}%;
                                            background:{{ $palette[$i % 7] }}"></div>
                            </div>
                            <small class="text-muted" style="width:36px;text-align:right">
                                {{ round(($cat->total_revenue/$totalRev)*100) }}%
                            </small>
                        </div>
                        <small class="text-muted">{{ number_format($cat->total_qty) }} item · {{ $cat->total_orders }} order</small>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── ROW 2: Rating + User Aktif ─────────────────────────────────── --}}
    <div class="row g-4 mt-0">

        {{-- 3. Rating Produk --}}
        <div class="col-xl-5">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-star-fill text-warning"></i> Rating Produk Teratas
                </div>
                @if($productRatings->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <table class="table table-borderless mb-0">
                    <thead>
                        <tr><th>Produk</th><th>Kategori</th><th class="text-center">Rating</th><th class="text-end">Reviews</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($productRatings as $p)
                        <tr>
                            <td class="fw-semibold" style="color:#1a3c5e">{{ $p->name }}</td>
                            <td><span class="badge bg-light text-dark">{{ $p->category_name }}</span></td>
                            <td class="text-center">
                                <div class="stars">
                                    @for ($s=1;$s<=5;$s++)
                                        <i class="bi bi-star{{ $s<=round($p->avg_rating)?'-fill':'' }}"></i>
                                    @endfor
                                </div>
                                <small class="fw-semibold">{{ number_format($p->avg_rating,1) }}</small>
                            </td>
                            <td class="text-end text-muted">{{ number_format($p->total_reviews) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- 4. User Paling Aktif --}}
        <div class="col-xl-7">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-person-fill-check text-success"></i> Top 10 User Paling Aktif
                </div>
                @if($activeUsers->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <table class="table table-borderless mb-0">
                    <thead>
                        <tr>
                            <th>#</th><th>User</th>
                            <th class="text-center">Order</th>
                            <th class="text-end">Total Belanja</th>
                            <th class="text-end">Avg/Order</th>
                            <th>Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activeUsers as $i => $u)
                        <tr>
                            <td>
                                @php $rc = match($i){0=>'rank-1',1=>'rank-2',2=>'rank-3',default=>'rank-n'}; @endphp
                                <span class="badge-rank {{ $rc }}">{{ $i+1 }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color:#1a3c5e">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->email }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $u->total_orders }}</span>
                            </td>
                            <td class="text-end fw-semibold text-success">
                                Rp {{ number_format($u->total_spent,0,',','.') }}
                            </td>
                            <td class="text-end text-muted">
                                Rp {{ number_format($u->avg_order_value,0,',','.') }}
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($u->last_order_at)->diffForHumans() }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

    </div>

    {{-- ── ROW 3: Sentimen Rating + Status Kupon ──────────────────────────── --}}
    <div class="row g-4 mt-0">

        {{-- 5. Analisis Sentimen Rating --}}
        <div class="col-xl-6">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-emoji-smile-fill text-success"></i> Analisis Sentimen Rating
                </div>

                @php
                    $sentimentConfig = [
                        'positif' => ['label' => 'Positif (4–5 ⭐)', 'color' => '#1a7a4a'],
                        'netral'  => ['label' => 'Netral (3 ⭐)',    'color' => '#b7950b'],
                        'negatif' => ['label' => 'Negatif (1–2 ⭐)', 'color' => '#c0392b'],
                    ];
                @endphp

                <div class="d-flex flex-column gap-3">
                    @foreach ($sentimentConfig as $key => $cfg)
                        <div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold" style="font-size:.875rem">{{ $cfg['label'] }}</span>
                                <span class="fw-semibold" style="color:{{ $cfg['color'] }}">
                                    {{ $sentiment[$key]['total'] }} review ({{ $sentiment[$key]['percent'] }}%)
                                </span>
                            </div>
                            <div class="rev-bar">
                                <div class="rev-fill"
                                     style="width:{{ $sentiment[$key]['percent'] }}%; background:{{ $cfg['color'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 6. Status Kupon --}}
        <div class="col-xl-6">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-ticket-perforated-fill text-primary"></i> Status Kupon
                </div>

                <div class="row g-3">
                    <div class="col-4">
                        <div class="card-stat text-center" style="background:#eafaf1">
                            <div class="value" style="color:#1a7a4a">{{ $couponStats->active_count ?? 0 }}</div>
                            <div class="label">Kupon Aktif</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card-stat text-center" style="background:#fdecea">
                            <div class="value" style="color:#c0392b">{{ $couponStats->expired_count ?? 0 }}</div>
                            <div class="label">Kupon Kadaluarsa</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card-stat text-center" style="background:#e8f4fd">
                            <div class="value" style="color:#1a6fad">{{ $couponStats->total_usage ?? 0 }}</div>
                            <div class="label">Total Penggunaan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>{{-- end .main-content --}}

@push('scripts')
<script>
    // ── Period button toggle ───────────────────────────────────────────────────
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const period = this.dataset.period;
            document.getElementById('periodInput').value = period;
            document.getElementById('customRange').style.display =
                period === 'custom' ? 'flex' : 'none';

            if (period !== 'custom') document.getElementById('filterForm').submit();
        });
    });

    if (document.getElementById('periodInput').value === 'custom') {
        document.getElementById('customRange').style.display = 'flex';
    }

    // ══════════════════════════════════════════════════════════════════════════
    // ── [BARU] Line Chart — Tren Revenue Harian ───────────────────────────────
    // ══════════════════════════════════════════════════════════════════════════
    @if(!$revenueByDate->isEmpty())
    (function () {
        // ── Data dari Blade/PHP ──────────────────────────────────────────────
        const rawLabels  = @json($revenueByDate->pluck('order_date'));
        const rawRevenue = @json($revenueByDate->pluck('daily_revenue')->map(fn($v) => (float)$v));
        const rawOrders  = @json($revenueByDate->pluck('daily_orders')->map(fn($v) => (int)$v));

        // Format label tanggal ke "dd Mon" (bahasa Indonesia)
        const labels = rawLabels.map(d => {
            const dt = new Date(d + 'T00:00:00');
            return dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
        });

        // Titik otomatis disembunyikan jika data > 30 hari (lebih bersih)
        const showPoints = labels.length <= 30;

        const ctx = document.getElementById('revenueChart').getContext('2d');

        // ── Gradient fill untuk dataset Revenue ─────────────────────────────
        const gradRevenue = ctx.createLinearGradient(0, 0, 0, 280);
        gradRevenue.addColorStop(0,   'rgba(26, 60, 94, 0.20)');
        gradRevenue.addColorStop(1,   'rgba(26, 60, 94, 0.00)');

        const gradOrders = ctx.createLinearGradient(0, 0, 0, 280);
        gradOrders.addColorStop(0,   'rgba(244, 168, 32, 0.18)');
        gradOrders.addColorStop(1,   'rgba(244, 168, 32, 0.00)');

        // ── Dataset definitions ──────────────────────────────────────────────
        const dsRevenue = {
            label: 'Revenue (Rp)',
            data: rawRevenue,
            yAxisID: 'yRevenue',
            borderColor: '#1a3c5e',
            backgroundColor: gradRevenue,
            borderWidth: 2.5,
            pointBackgroundColor: '#1a3c5e',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: showPoints ? 4 : 0,
            pointHoverRadius: 6,
            tension: 0.35,
            fill: true,
        };

        const dsOrders = {
            label: 'Jumlah Order',
            data: rawOrders,
            yAxisID: 'yOrders',
            borderColor: '#f4a820',
            backgroundColor: gradOrders,
            borderWidth: 2,
            borderDash: [5, 4],
            pointBackgroundColor: '#f4a820',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: showPoints ? 4 : 0,
            pointHoverRadius: 6,
            tension: 0.35,
            fill: true,
        };

        // ── Chart instance ───────────────────────────────────────────────────
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [dsRevenue, dsOrders],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        display: false, // kita pakai custom toggle buttons
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26,60,94,0.92)',
                        titleFont: { size: 12 },
                        bodyFont: { size: 11 },
                        padding: 10,
                        callbacks: {
                            title: items => items[0].label,
                            label: ctx => {
                                if (ctx.datasetIndex === 0) {
                                    return '  Revenue : Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                                }
                                return '  Order   : ' + ctx.parsed.y + ' transaksi';
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { color: '#f0f2f5', drawBorder: false },
                        ticks: {
                            font: { size: 10 },
                            maxTicksLimit: labels.length > 60 ? 10 : (labels.length > 30 ? 15 : 20),
                            color: '#6c757d',
                        },
                    },
                    yRevenue: {
                        position: 'left',
                        grid: { color: '#f0f2f5', drawBorder: false },
                        ticks: {
                            font: { size: 10 },
                            color: '#1a3c5e',
                            callback: v => {
                                if (v >= 1_000_000_000) return 'Rp ' + (v / 1_000_000_000).toFixed(1) + 'M';
                                if (v >= 1_000_000)     return 'Rp ' + (v / 1_000_000).toFixed(1) + 'jt';
                                if (v >= 1_000)         return 'Rp ' + (v / 1_000).toFixed(0) + 'rb';
                                return 'Rp ' + v;
                            },
                        },
                    },
                    yOrders: {
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            font: { size: 10 },
                            color: '#f4a820',
                            callback: v => v + ' order',
                        },
                    },
                },
            },
        });

        // ── Toggle chart mode (Revenue / Orders / Keduanya) ──────────────────
        window.switchChart = function (mode) {
            document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));

            if (mode === 'revenue') {
                document.getElementById('toggleRevenue').classList.add('active');
                revenueChart.data.datasets[0].hidden = false;
                revenueChart.data.datasets[1].hidden = true;
                revenueChart.options.scales.yOrders.display = false;
                revenueChart.options.scales.yRevenue.display = true;
            } else if (mode === 'orders') {
                document.getElementById('toggleOrders').classList.add('active');
                revenueChart.data.datasets[0].hidden = true;
                revenueChart.data.datasets[1].hidden = false;
                revenueChart.options.scales.yOrders.display = true;
                revenueChart.options.scales.yRevenue.display = false;
            } else {
                document.getElementById('toggleBoth').classList.add('active');
                revenueChart.data.datasets[0].hidden = false;
                revenueChart.data.datasets[1].hidden = false;
                revenueChart.options.scales.yOrders.display = true;
                revenueChart.options.scales.yRevenue.display = true;
            }

            revenueChart.update();
        };

        // Default: tampilkan Revenue saja
        switchChart('revenue');
    })();
    @endif
</script>
@endpush

@endsection
