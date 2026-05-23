<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Masuk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #2E8B57; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { color: #2E8B57; margin: 0; font-size: 16px; }
        .header p { margin: 3px 0; color: #666; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2E8B57; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e0e0e0; }
        tr:nth-child(even) { background: #f5f5f5; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { background: #e8f5ee; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KLINIK GIGI DAENGTISIA</h2>
        <p>Laporan Stok Masuk Barang</p>
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">No. Transaksi</th>
                <th width="10%">Tanggal</th>
                <th width="24%">Barang</th>
                <th width="16%">Supplier</th>
                <th width="8%" class="text-right">Jumlah</th>
                <th width="12%" class="text-right">Harga Satuan</th>
                <th width="12%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($data as $i => $d)
            @php $total += $d->total_harga; @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $d->nomor_transaksi }}</td>
                <td class="text-center">{{ $d->tanggal->format('d/m/Y') }}</td>
                <td>{{ $d->barang?->nama }}</td>
                <td>{{ $d->supplier?->nama ?? '-' }}</td>
                <td class="text-right">{{ number_format($d->jumlah, 2) }}</td>
                <td class="text-right">{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($d->total_harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="7" class="text-right">Total Nilai:</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Total Transaksi: {{ $data->count() }} &bull; Sistem Inventori Klinik Gigi Daengtisia</p>
    </div>
</body>
</html>
