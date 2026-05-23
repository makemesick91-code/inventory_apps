<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #2E8B57; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { color: #2E8B57; margin: 0; font-size: 16px; }
        .header p { margin: 3px 0; color: #666; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #2E8B57; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e0e0e0; }
        tr:nth-child(even) { background: #f5f5f5; }
        .badge-habis { color: #dc3545; font-weight: bold; }
        .badge-menipis { color: #FFC107; font-weight: bold; }
        .badge-normal { color: #2E8B57; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 8px; }
        .total-row { background: #e8f5ee; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KLINIK GIGI DAENGTISIA</h2>
        <p>Laporan Data Stok Barang</p>
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">Kode</th>
                <th width="28%">Nama Barang</th>
                <th width="14%">Kategori</th>
                <th width="8%">Satuan</th>
                <th width="8%" class="text-right">Stok</th>
                <th width="8%" class="text-right">Min</th>
                <th width="12%" class="text-right">Harga Beli</th>
                <th width="14%" class="text-right">Nilai Stok</th>
                <th width="8%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($barang as $i => $b)
            @php $nilai = $b->stok * $b->harga_beli; $total += $nilai; @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $b->kode }}</td>
                <td>{{ $b->nama }}</td>
                <td>{{ $b->kategori?->nama }}</td>
                <td class="text-center">{{ $b->satuan?->singkatan }}</td>
                <td class="text-right">{{ number_format($b->stok, 2) }}</td>
                <td class="text-right">{{ number_format($b->stok_minimum, 2) }}</td>
                <td class="text-right">{{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($nilai, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($b->stok <= 0)
                        <span class="badge-habis">Habis</span>
                    @elseif($b->stok <= $b->stok_minimum)
                        <span class="badge-menipis">Menipis</span>
                    @else
                        <span class="badge-normal">Normal</span>
                    @endif
                </td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="8" class="text-right">Total Nilai Stok:</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Total Barang: {{ $barang->count() }} item &bull; Dokumen ini digenerate otomatis oleh Sistem Inventori Klinik Gigi Daengtisia</p>
    </div>
</body>
</html>
