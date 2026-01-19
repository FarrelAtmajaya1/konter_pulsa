{{-- resources/views/kasir/struk/ewallet.blade.php --}}
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $trx->transaction_code }}</title>
    <style>
        body {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            margin: 0;
            color: #111;
        }

        .paper {
            width: 320px;
            padding: 12px;
            margin: 0 auto;
        }

        .center {
            text-align: center;
        }

        .muted {
            color: #555;
            font-size: 12px;
        }

        .line {
            border-top: 1px dashed #999;
            margin: 10px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
        }

        .big {
            font-size: 14px;
            font-weight: 800;
        }

        .btn {
            display: inline-block;
            padding: 10px 12px;
            border: 1px solid #111;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            font-size: 12px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .paper {
                width: auto;
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div class="paper">
        <div class="center big">{{ config('konter.store_name') }}</div>
        <div class="center muted">{{ config('konter.store_addr') }}</div>
        <div class="center muted">{{ config('konter.store_phone') }}</div>

        <div class="line"></div>

        <div class="row"><span>Kode</span><b>{{ $trx->transaction_code }}</b></div>
        <div class="row"><span>Waktu</span><span>{{ $trx->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="row"><span>Kasir</span><span>{{ $trx->user?->name ?? '-' }}</span></div>

        <div class="line"></div>

        <div class="row"><span>Jenis</span><b>E-WALLET</b></div>

        {{-- NEW: Provider --}}
        <div class="row"><span>Provider</span><span>{{ $trx->product?->provider?->name ?? '-' }}</span></div>

        {{-- NEW: Nilai Top Up (amount di tabel konter_e_wallet_transactions) --}}
        <div class="row">
            <span>Top Up</span>
            <b>Rp {{ number_format((int) $trx->product?->nominal) }}</b>
        </div>

        <div class="row"><span>Nama Penerima</span><span>{{ $trx->eWalletTransaction?->recipient ?? '-' }}</span>
        </div>

        {{-- tujuan tetap pakai customer_phone (nomor tujuan/top up) --}}
        <div class="row"><span>Tujuan</span><b>{{ $trx->customer_phone }}</b></div>

        <div class="line"></div>

        {{-- tetap tampilkan total bayar (harga yang dibayar customer) --}}
        <div class="row"><span>Total Bayar</span><b>Rp {{ number_format($trx->amount) }}</b></div>
        <div class="row"><span>Status</span><b>{{ strtoupper($trx->status) }}</b></div>

        <div class="line"></div>
        <div class="center muted">Terima kasih 🙏</div>

        <div class="center no-print" style="margin-top:12px;">
            <button class="btn" onclick="window.print()">Cetak</button>
            <button class="btn" onclick="window.close()" style="margin-left:8px;">Tutup</button>
        </div>
    </div>

    <script>
        if (new URLSearchParams(location.search).get('auto') === '1') window.print();
    </script>
</body>

</html>
