@extends('layouts.admin')

@section('title', 'Admin • Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Ringkasan transaksi hari ini dan 7 hari terakhir.')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-card>
            <div class="text-sm text-konter-muted">Total Transaksi Sukses (Hari ini)</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($totalTodayCount) }}</div>
            <div class="text-sm text-konter-muted mt-1">Omzet: <span class="font-semibold text-konter-text">Rp
                    {{ number_format($totalTodayOmzet) }}</span></div>
        </x-card>

        <x-card>
            <div class="text-sm text-konter-muted">Pulsa/Data (Hari ini)</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($pulsaTodayCount) }}</div>
            <div class="text-sm text-konter-muted mt-1">Omzet: <span class="font-semibold text-konter-text">Rp
                    {{ number_format($pulsaTodayOmzet) }}</span></div>
        </x-card>

        <x-card>
            <div class="text-sm text-konter-muted">E-Wallet (Hari ini)</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($ewalletTodayCount) }}</div>
            <div class="text-sm text-konter-muted mt-1">Omzet: <span class="font-semibold text-konter-text">Rp
                    {{ number_format($ewalletTodayOmzet) }}</span></div>
        </x-card>

        <x-card>
            <div class="text-sm text-konter-muted">Listrik (Hari ini)</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($plnTodayCount) }}</div>
            <div class="text-sm text-konter-muted mt-1">Omzet: <span class="font-semibold text-konter-text">Rp
                    {{ number_format($plnTodayOmzet) }}</span></div>
        </x-card>
    </div>

    <x-card>
        <div class="text-sm font-semibold mb-3">Ringkasan 7 Hari Terakhir (Success)</div>

        <div class="table-base overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-right">Pulsa/Data</th>
                        <th class="px-4 py-3 text-right">E-Wallet</th>
                        <th class="px-4 py-3 text-right">Listrik</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Omzet</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dailyRows as $r)
                        <tr class="table-row">
                            <td class="px-4 py-3 text-sm">
                                {{ \Carbon\Carbon::parse($r['date'])->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm">{{ number_format($r['pulsa_count']) }}</td>
                            <td class="px-4 py-3 text-right text-sm">{{ number_format($r['ewallet_count']) }}</td>
                            <td class="px-4 py-3 text-right text-sm">{{ number_format($r['pln_count']) }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold">{{ number_format($r['total_count']) }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-semibold">Rp
                                {{ number_format($r['total_omzet']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
