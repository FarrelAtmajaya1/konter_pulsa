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

        .token {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            word-break: break-word;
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

        <div class="row"><span>Jenis</span><b>PLN {{ strtoupper($trx->type) }}</b></div>
        <div class="row"><span>Customer ID</span><span>{{ $trx->customer_id }}</span></div>
        <div class="row"><span>No. Meter</span><b>{{ $trx->meter_number }}</b></div>

        <div class="line"></div>

        <div class="row"><span>Nominal</span><span>Rp {{ number_format($trx->nominal) }}</span></div>
        <div class="row"><span>Admin Fee</span><span>Rp {{ number_format($trx->admin_fee) }}</span></div>
        <div class="row"><span>Total</span><b>Rp {{ number_format($trx->total_amount) }}</b></div>

        <div class="row"><span>Status</span><b>{{ strtoupper($trx->status) }}</b></div>

        @if ($trx->type === 'prabayar' && $trx->status === 'success' && $trx->token)
            <div class="line"></div>
            <div class="muted">TOKEN</div>
            <div class="token">{{ $trx->token }}</div>
        @endif

        @if ($trx->pln_ref_id)
            <div class="line"></div>
            <div class="row"><span>Ref PLN</span><b>{{ $trx->pln_ref_id }}</b></div>
        @endif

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
