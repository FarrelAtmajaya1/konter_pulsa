<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Konter</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #0f172a;
        }

        .muted {
            color: #64748b;
        }

        .h1 {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .row {
            margin: 0 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #e2e8f0;
            padding: 8px;
        }

        th {
            background: #f8fafc;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .card {
            border: 1px solid #e2e8f0;
            padding: 10px;
            border-radius: 6px;
        }

        .grid {
            width: 100%;
        }

        .grid td {
            border: none;
            padding: 0;
            vertical-align: top;
        }
    </style>
</head>

<body>
    <div class="row">
        <div class="h1">Laporan Konter</div>
        <div class="muted">Periode: {{ $from }} s/d {{ $to }} @if ($kasir)
                • Kasir: {{ $kasir }}
            @endif
        </div>
    </div>

    <table class="grid">
        <tr>
            <td style="width:25%; padding-right:10px;">
                <div class="card">
                    <div class="muted">Total Omzet</div>
                    <div><b>Rp {{ number_format($totalOmzet) }}</b></div>
                </div>
            </td>
            <td style="width:25%; padding-right:10px;">
                <div class="card">
                    <div class="muted">Total Profit</div>
                    <div><b>Rp {{ number_format($totalProfit) }}</b></div>
                </div>
            </td>
            <td style="width:25%; padding-right:10px;">
                <div class="card">
                    <div class="muted">Omzet Produk</div>
                    <div><b>Rp {{ number_format($produkOmzet) }}</b></div>
                </div>
            </td>
            <td style="width:25%;">
                <div class="card">
                    <div class="muted">Omzet Listrik</div>
                    <div><b>Rp {{ number_format($plnOmzet) }}</b></div>
                </div>
            </td>
        </tr>
    </table>

    <div class="row" style="margin-top:12px;">
        <b>Ringkasan per Tipe Produk (Success)</b>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tipe</th>
                <th class="right">Qty</th>
                <th class="right">Omzet</th>
                <th class="right">Profit</th>
            </tr>
        </thead>
        <tbody>
            @foreach (['pulsa', 'data', 'e_wallet'] as $t)
                @php
                    $row = $byType[$t] ?? null;
                    $qty = (int) ($row->qty ?? 0);
                    $omz = (int) ($row->omzet ?? 0);
                    $prf = (int) ($row->profit ?? 0);
                @endphp
                <tr>
                    <td>{{ $t }}</td>
                    <td class="right">{{ number_format($qty) }}</td>
                    <td class="right">Rp {{ number_format($omz) }}</td>
                    <td class="right">Rp {{ number_format($prf) }}</td>
                </tr>
            @endforeach
            <tr>
                <td><b>Listrik</b></td>
                <td class="right">{{ number_format($plnQty) }}</td>
                <td class="right">Rp {{ number_format($plnOmzet) }}</td>
                <td class="right">Rp {{ number_format($plnProfit) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="row" style="margin-top:12px;">
        <b>Total Penjualan per Produk (Success)</b>
    </div>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Provider</th>
                <th>Tipe</th>
                <th class="right">Nominal</th>
                <th class="right">Qty</th>
                <th class="right">Omzet</th>
                <th class="right">Profit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productRows as $r)
                <tr>
                    <td>{{ $r->product_name }}</td>
                    <td>{{ $r->provider_name }}</td>
                    <td>{{ $r->product_type }}</td>
                    <td class="right">{{ number_format($r->nominal) }}</td>
                    <td class="right">{{ number_format($r->qty) }}</td>
                    <td class="right">Rp {{ number_format($r->omzet) }}</td>
                    <td class="right">Rp {{ number_format($r->profit) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="muted">Tidak ada transaksi sukses di rentang tanggal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="row muted" style="margin-top:12px;">
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>

</html>
