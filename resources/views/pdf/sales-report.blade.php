@php
    use App\Support\Currency;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan RahmatKomputer</title>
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
    </style>
</head>
<body>
    <h1>Laporan Penjualan — RahmatKomputer</h1>
    <div class="subtitle">Periode: {{ $dari }} s/d {{ $sampai }} · Filter Status: {{ ucfirst($status) }} · Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

    <table class="kpi">
        <tr>
            <td><div class="kpi-label">Jumlah Transaksi</div><div class="kpi-val">{{ $totalTransaksi }}</div></td>
            <td><div class="kpi-label">Unit Terjual</div><div class="kpi-val">{{ $totalUnit }} unit</div></td>
            <td><div class="kpi-label">Total Omzet</div><div class="kpi-val" style="color: #0066CC;">{{ Currency::rupiah($totalOmzet) }}</div></td>
            <td><div class="kpi-label">Estimasi Laba Kotor</div><div class="kpi-val">{{ Currency::rupiah($estimasiLaba) }}</div></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th class="center">Status</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sales as $sale)
                <tr>
                    <td>{{ $sale->no_invoice }}</td>
                    <td>{{ $sale->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->customer?->nama ?? 'Pelanggan Umum' }}</td>
                    <td>{{ $sale->user?->name ?? '-' }}</td>
                    <td class="center">{{ ucfirst($sale->status) }}</td>
                    <td class="right">{{ Currency::rupiah($sale->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
