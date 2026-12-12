<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Checklist Ticket Selesai — Neo Dexter</title>
    <style>
        @page {
            margin: 16px 14px 18px 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8px;
            color: #24303a;
            margin: 0;
        }

        table.banner {
            width: 100%;
            border-collapse: collapse;
            background-color: #1c2b4a;
        }

        table.banner td {
            padding: 12px 14px;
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
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .brand-rule {
            width: 42%;
            height: 2px;
            background-color: #4a7fd4;
            margin-top: 6px;
        }

        .brand-sub {
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .brand-sub-note {
            color: #b9c6de;
            font-size: 7.5px;
            margin-top: 2px;
        }

        .period {
            margin: 8px 0 10px 0;
            padding: 5px 10px;
            background-color: #eef2f9;
            border-left: 3px solid #4a7fd4;
            color: #3d4c63;
            font-size: 8px;
        }

        .period strong {
            color: #1c2b4a;
        }

        .ticket-block {
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .ticket-caption {
            font-size: 8px;
            font-weight: bold;
            color: #1c2b4a;
            padding: 0 0 3px 2px;
        }

        .ticket-caption span {
            font-weight: normal;
            color: #6a7a92;
            font-size: 7px;
        }

        table.ticket {
            width: 100%;
            border-collapse: collapse;
        }

        table.ticket th {
            background-color: #5b74b8;
            color: #ffffff;
            font-size: 6.8px;
            font-weight: bold;
            text-align: left;
            padding: 5px 5px;
            border: 1px solid #4a62a5;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            vertical-align: middle;
        }

        table.ticket th.col-no {
            width: 5%;
            text-align: center;
        }

        table.ticket th.col-uraian {
            width: 43%;
        }

        table.ticket th.col-date {
            width: 17.33%;
            text-align: center;
        }

        table.ticket td {
            border: 1px solid #cfd6e0;
            padding: 4px 5px;
            font-size: 7.2px;
            line-height: 1.4;
            vertical-align: top;
        }

        table.ticket td.center {
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
        }

        table.ticket td.no {
            text-align: center;
            font-weight: bold;
            color: #5b74b8;
            font-size: 9px;
            vertical-align: middle;
        }

        .row-label {
            font-weight: bold;
            color: #3d4c63;
        }

        .row-value {
            color: #24303a;
            white-space: pre-line;
        }

        table.ticket tr.meta td {
            background-color: #f6f8fc;
            color: #6a7a92;
            font-size: 6.6px;
            padding: 3px 5px;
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
            font-size: 6.5px;
            color: #8b98ab;
            text-align: right;
        }
    </style>
</head>
<body>
    <table class="banner">
        <tr>
            <td class="banner-left">
                <div class="brand-title">CHECKLIST</div>
                <div class="brand-rule"></div>
            </td>
            <td class="banner-right">
                <div class="brand-sub">NEO DEXTER</div>
                <div class="brand-sub-note">Ticket perbaikan QA</div>
            </td>
        </tr>
    </table>

    <div class="period">
        Ticket selesai dikerjakan: <strong>{{ $periodLabel }}</strong>
        &nbsp;·&nbsp; Total: <strong>{{ $tickets->count() }}</strong> ticket
    </div>

    @forelse ($tickets as $ticket)
        <div class="ticket-block">
            <div class="ticket-caption">
                {{ $ticket->judul }}
                <span>&middot; {{ $ticket->modul }} &middot; {{ $ticket->halaman_menu }}</span>
            </div>

            <table class="ticket">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-uraian">Uraian</th>
                        <th class="col-date">Tanggal minta dikerjakan</th>
                        <th class="col-date">Selesai dikerjakan</th>
                        <th class="col-date">Diverifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="no" rowspan="3">{{ $loop->iteration }}</td>
                        <td>
                            <span class="row-label">Masalah:</span>
                            <span class="row-value"> {{ $ticket->verification?->masalah ?: '-' }}</span>
                        </td>
                        <td class="center" rowspan="3">{{ $ticket->tanggal_diminta?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="center" rowspan="3">{{ $ticket->selesai_dikerjakan?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="center" rowspan="3">{{ $ticket->diverifikasi_tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>
                            <span class="row-label">Langkah / Skenario Uji:</span>
                            <span class="row-value"> {{ $ticket->verification?->langkah_uji ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="row-label">Hasil:</span>
                            <span class="row-value"> {{ $ticket->verification?->hasil ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr class="meta">
                        <td colspan="5">
                            PIC: {{ $ticket->picList() }}
                            &middot; Prioritas: {{ $ticket->prioritas->value }}
                            &middot; Status: {{ $ticket->status->value }}
                            &middot; Dicek oleh: {{ $ticket->verification?->dicek_oleh ?? '-' }}
                            &middot; Ada bukti: {{ $ticket->verification?->ada_bukti ? 'Ya' : 'Belum' }}
                            &middot; Status bukti: {{ $ticket->verification?->status_bukti->value ?? 'BUKTI KURANG' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @empty
        <div class="empty">Belum ada ticket selesai pada periode ini.</div>
    @endforelse

    <div class="footer">Dibuat: {{ $generatedAt->locale('id')->translatedFormat('d F Y H:i') }}</div>
</body>
</html>
