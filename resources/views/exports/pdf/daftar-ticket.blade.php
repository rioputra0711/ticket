<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Ticket — Neo Dexter</title>
    <style>
        @page {
            margin: 14px 12px 16px 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 7px;
            color: #24303a;
            margin: 0;
        }

        table.banner {
            width: 100%;
            border-collapse: collapse;
            background-color: #1c2b4a;
        }

        table.banner td {
            padding: 10px 12px;
            vertical-align: middle;
        }

        .banner-left {
            width: 60%;
        }

        .banner-right {
            width: 40%;
            text-align: right;
        }

        .brand-title {
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .brand-rule {
            width: 42%;
            height: 2px;
            background-color: #4a7fd4;
            margin-top: 5px;
        }

        .brand-sub {
            color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.4px;
        }

        .brand-sub-note {
            color: #b9c6de;
            font-size: 6.8px;
            margin-top: 2px;
        }

        .period {
            margin: 8px 0 8px 0;
            padding: 5px 9px;
            background-color: #eef2f9;
            border-left: 3px solid #4a7fd4;
            color: #3d4c63;
            font-size: 7.5px;
        }

        .period strong {
            color: #1c2b4a;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background-color: #5b74b8;
            color: #ffffff;
            font-size: 6.2px;
            font-weight: bold;
            text-align: left;
            padding: 4px 4px;
            border: 1px solid #4a62a5;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            vertical-align: middle;
        }

        table.data td {
            border: 1px solid #cfd6e0;
            padding: 3px 4px;
            font-size: 6.6px;
            line-height: 1.35;
            vertical-align: top;
        }

        table.data td.center {
            text-align: center;
        }

        table.data td.num {
            text-align: center;
            font-weight: bold;
            color: #5b74b8;
        }

        table.data tr.alt td {
            background-color: #f7f9fc;
        }

        .cell-judul {
            font-weight: bold;
            color: #1c2b4a;
        }

        .cell-detail {
            white-space: pre-line;
            color: #3d4c63;
        }

        .empty {
            margin-top: 10px;
            padding: 16px;
            border: 1px dashed #b9c6de;
            color: #6a7a92;
            font-size: 8px;
            text-align: center;
        }

        .footer {
            margin-top: 6px;
            font-size: 6.2px;
            color: #8b98ab;
            text-align: right;
        }
    </style>
</head>
<body>
    <table class="banner">
        <tr>
            <td class="banner-left">
                <div class="brand-title">DAFTAR TICKET</div>
                <div class="brand-rule"></div>
            </td>
            <td class="banner-right">
                <div class="brand-sub">NEO DEXTER</div>
                <div class="brand-sub-note">Rekap perbaikan modul &middot; QA</div>
            </td>
        </tr>
    </table>

    <div class="period">
        Total <strong>{{ $tickets->count() }}</strong> ticket
        &middot; Selesai <strong>{{ $tickets->where('status', \App\Enums\TicketStatus::Selesai)->count() }}</strong>
        &middot; Dicetak {{ $generatedAt->locale('id')->translatedFormat('d F Y H:i') }}
    </div>

    @if ($tickets->isEmpty())
        <div class="empty">Belum ada ticket.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 3.5%;">No</th>
                    <th style="width: 9%;">Modul</th>
                    <th style="width: 10%;">Halaman / Menu</th>
                    <th style="width: 15%;">Judul Ticket</th>
                    <th style="width: 23%;">Penjelasan Detail</th>
                    <th style="width: 5.5%;">Prioritas</th>
                    <th style="width: 6%;">Status</th>
                    <th style="width: 7%;">PIC</th>
                    <th style="width: 6.5%;">Minta dikerjakan</th>
                    <th style="width: 6.5%;">Selesai dikerjakan</th>
                    <th style="width: 6.5%;">Diverifikasi</th>
                    <th style="width: 6.5%;">Bukti QA</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tickets as $ticket)
                    <tr @class(['alt' => $loop->even])>
                        <td class="num">{{ $ticket->nomor }}</td>
                        <td>{{ $ticket->modul }}</td>
                        <td>{{ $ticket->halaman_menu }}</td>
                        <td class="cell-judul">{{ $ticket->judul }}</td>
                        <td class="cell-detail">{{ $ticket->penjelasanBukti() ?: '-' }}</td>
                        <td class="center">{{ $ticket->prioritas->value }}</td>
                        <td class="center">{{ $ticket->status->value }}</td>
                        <td>{{ $ticket->picList() }}</td>
                        <td class="center">{{ $ticket->tanggal_diminta?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="center">{{ $ticket->selesai_dikerjakan?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="center">{{ $ticket->diverifikasi_tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="center">{{ $ticket->verification?->status_bukti->value ?? 'BUKTI KURANG' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">Dibuat: {{ $generatedAt->locale('id')->translatedFormat('d F Y H:i') }}</div>
</body>
</html>
