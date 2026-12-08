@php
    use App\Support\Currency;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok RahmatKomputer</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1D1D1F; font-size: 11px; margin: 24px; }
        h1 { font-size: 18px; margin: 0 0 4px 0; }
        .subtitle { font-size: 11px; color: #6E6E73; margin-bottom: 16px; }
        .kpi { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .kpi td { border: 1px solid #D2D2D7; background: #F5F5F7; padding: 10px; width: 25%; }
        .kpi-label { font-size: 10px; color: #6E6E73; }
        .kpi-val { font-size: 14px; font-weight: bold; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #1D1D1F; color: #FFFFFF; padding: 7px 8px; text-align: left; font-size: 10px; }
        table.data td { border-bottom: 1px solid #E5E5EA; padding: 7px 8px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .low { color: #B45309; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Stok Gudang — RahmatKomputer</h1>
    <div class="subtitle">Dicetak: {{ now()->format('d/m/Y H:i') }} {{ $onlyLow ? '· Khusus Stok Menipis' : '' }}</div>

    <table class="kpi">
        <tr>
            <td><div class="kpi-label">Total SKU</div><div class="kpi-val">{{ $totalSku }}</div></td>
            <td><div class="kpi-label">Total Unit Stok</div><div class="kpi-val">{{ number_format($totalUnit, 0, ',', '.') }}</div></td>
            <td><div class="kpi-label">Valuasi Modal</div><div class="kpi-val">{{ Currency::rupiah($nilaiModal) }}</div></td>
            <td><div class="kpi-label">SKU Stok Menipis</div><div class="kpi-val" style="color: #B45309;">{{ $lowStockCount }}</div></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="right">Harga Beli</th>
                <th class="right">Harga Jual</th>
                <th class="center">Stok</th>
                <th class="center">Min</th>
                <th class="right">Nilai Modal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->kode_sku }}</td>
                    <td>{{ $product->nama }}</td>
                    <td>{{ $product->category?->nama ?? '-' }}</td>
                    <td class="right">{{ Currency::rupiah($product->harga_beli) }}</td>
                    <td class="right">{{ Currency::rupiah($product->harga_jual) }}</td>
                    <td class="center {{ $product->isLowStock() ? 'low' : '' }}">{{ $product->stok }}</td>
                    <td class="center">{{ $product->stok_minimum }}</td>
                    <td class="right">{{ Currency::rupiah($product->stok * $product->harga_beli) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
