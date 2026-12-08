@php
    use App\Support\Currency;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $sale->no_invoice }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1D1D1F; font-size: 12px; margin: 28px; }
        .header { border-bottom: 2px solid #1D1D1F; padding-bottom: 14px; margin-bottom: 20px; }
        .header table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 20px; font-weight: bold; color: #1D1D1F; }
        .sub { font-size: 10px; color: #6E6E73; margin-top: 3px; }
        .inv-no { font-size: 14px; font-weight: bold; color: #0066CC; margin-top: 10px; }
        .meta { text-align: right; font-size: 11px; line-height: 1.6; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th { background: #F5F5F7; border-bottom: 1px solid #D2D2D7; text-align: left; padding: 8px; font-size: 10px; text-transform: uppercase; color: #515154; }
        table.items td { border-bottom: 1px solid #E5E5EA; padding: 9px 8px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .summary { width: 280px; margin-left: auto; margin-top: 18px; border-collapse: collapse; }
        .summary td { padding: 5px 0; font-size: 12px; }
        .summary .total { border-top: 2px solid #1D1D1F; font-size: 14px; font-weight: bold; padding-top: 8px; }
        .footer { margin-top: 40px; border-top: 1px solid #E5E5EA; padding-top: 10px; font-size: 10px; color: #6E6E73; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td valign="top">
                    <div class="brand">RahmatKomputer</div>
                    <div class="sub">Sistem Informasi &amp; Penjualan Perangkat Keras Resmi</div>
                    <div class="inv-no">{{ $sale->no_invoice }}</div>
                </td>
                <td valign="top" class="meta">
                    <div><strong>Tanggal:</strong> {{ $sale->tanggal->format('d/m/Y H:i') }}</div>
                    <div><strong>Pelanggan:</strong> {{ $sale->customer?->nama ?? 'Pelanggan Umum' }}</div>
                    <div><strong>Kasir:</strong> {{ $sale->user?->name ?? '-' }}</div>
                    <div><strong>Status:</strong> {{ strtoupper($sale->status) }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th class="right">Harga</th>
                <th class="center">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->details as $detail)
                <tr>
                    <td>{{ $detail->product?->kode_sku }}</td>
                    <td>{{ $detail->product?->nama }}</td>
                    <td class="right">{{ Currency::rupiah($detail->harga) }}</td>
                    <td class="center">{{ $detail->qty }}</td>
                    <td class="right">{{ Currency::rupiah($detail->subtotal) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Total Tagihan</td>
            <td class="right"><strong>{{ Currency::rupiah($sale->total) }}</strong></td>
        </tr>
        <tr>
            <td>Nominal Dibayar</td>
            <td class="right">{{ Currency::rupiah($sale->bayar) }}</td>
        </tr>
        <tr>
            <td class="total">Kembalian</td>
            <td class="right total" style="color: #0066CC;">{{ Currency::rupiah($sale->kembalian) }}</td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah berbelanja di RahmatKomputer. Simpan invoice ini sebagai bukti garansi resmi perangkat keras.
    </div>
</body>
</html>
