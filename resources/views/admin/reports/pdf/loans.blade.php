<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pinjaman - Koperasi Sarasehan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 14mm 16mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9pt;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat */
        .letterhead {
            width: 100%;
            border-bottom: 2.5px solid #172554;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .letterhead-table {
            width: 100%;
            border-collapse: collapse;
        }

        .letterhead-logo {
            width: 175px;
            vertical-align: middle;
        }

        .letterhead-logo img {
            max-width: 165px;
            max-height: 48px;
        }

        .letterhead-info {
            text-align: right;
            vertical-align: middle;
        }

        .report-title {
            font-size: 13pt;
            font-weight: bold;
            color: #172554;
            margin: 0 0 3px 0;
            letter-spacing: 0.3px;
        }

        .report-subtitle {
            font-size: 9pt;
            color: #4b5563;
            margin: 0;
        }

        .meta-bar {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.2pt;
            color: #4b5563;
        }

        .meta-bar td {
            padding: 2px 0;
        }

        .meta-right {
            text-align: right;
        }

        /* Summary KPI Cards */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }

        .summary-card {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 8px 10px;
            width: 25%;
            vertical-align: top;
        }

        .summary-card-accent {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .summary-label {
            font-size: 7.5pt;
            color: #64748b;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .summary-value {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
        }

        .summary-value-accent {
            color: #047857;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.2pt;
            margin-bottom: 16px;
        }

        .data-table thead th {
            background-color: #172554;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #172554;
            font-size: 7.8pt;
        }

        .data-table tbody td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .data-table tfoot td {
            background-color: #f1f5f9;
            font-weight: bold;
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            color: #0f172a;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-muted { color: #64748b; font-size: 7.5pt; }
        .nowrap { white-space: nowrap; }

        /* Status Badges */
        .status {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.2pt;
            font-weight: bold;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-approved { background-color: #dbeafe; color: #1e40af; }
        .status-active { background-color: #d1fae5; color: #065f46; }
        .status-paid_off { background-color: #e0e7ff; color: #3730a3; }
        .status-rejected { background-color: #fee2e2; color: #991b1b; }

        /* Signature Block */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .signature-note {
            width: 65%;
            vertical-align: bottom;
            font-size: 7.5pt;
            color: #64748b;
        }

        .signature-box {
            width: 35%;
            text-align: center;
            font-size: 8.5pt;
            vertical-align: top;
        }

        .signature-space {
            height: 46px;
        }

        .signature-line {
            border-top: 1px solid #334155;
            display: inline-block;
            width: 170px;
            padding-top: 3px;
            font-weight: bold;
            color: #0f172a;
        }

        /* Footer */
        .page-footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            font-size: 7.2pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    <div class="page-footer">
        Dokumen resmi dicetak dari sistem Koperasi Sarasehan · {{ $printedAt }}
    </div>

    <div class="letterhead">
        <table class="letterhead-table">
            <tr>
                <td class="letterhead-logo">
                    @if($logoDataUri)
                        <img src="{{ $logoDataUri }}" alt="Koperasi Sarasehan">
                    @else
                        <strong style="font-size: 14pt; color: #172554;">KOPERASI SARASEHAN</strong>
                    @endif
                </td>
                <td class="letterhead-info">
                    <p class="report-title">LAPORAN PINJAMAN ANGGOTA</p>
                    <p class="report-subtitle">Rekapitulasi pengajuan, potongan, dan pencairan bersih pinjaman</p>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta-bar">
        <tr>
            <td><strong>Instansi:</strong> Koperasi Sarasehan (Badan Hukum No: 123.456/BH/KDK)</td>
            <td class="meta-right"><strong>Tanggal Cetak:</strong> {{ $printedAt }}</td>
        </tr>
        <tr>
            <td><strong>Dicetak oleh:</strong> {{ $printedBy }}</td>
            <td class="meta-right"><strong>Jumlah Data:</strong> {{ $loans->count() }} pengajuan</td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <div class="summary-label">Total Pengajuan</div>
                <div class="summary-value">{{ $loans->count() }} Pinjaman</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Plafon</div>
                <div class="summary-value">Rp{{ number_format($totalPrincipal, 0, ',', '.') }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Potongan</div>
                <div class="summary-value">Rp{{ number_format($totalDeduction, 0, ',', '.') }}</div>
            </td>
            <td class="summary-card summary-card-accent">
                <div class="summary-label">Total Pencairan Bersih</div>
                <div class="summary-value summary-value-accent">Rp{{ number_format($totalDisbursement, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 82px;">Tanggal</th>
                <th>Nasabah</th>
                <th class="text-center" style="width: 58px;">Tenor</th>
                <th class="text-right" style="width: 105px;">Plafon</th>
                <th class="text-right" style="width: 98px;">Potongan</th>
                <th class="text-right" style="width: 108px;">Pencairan Bersih</th>
                <th class="text-center" style="width: 82px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $idx => $loan)
                @php
                    $statusLabels = [
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'active' => 'Aktif',
                        'paid_off' => 'Lunas',
                        'rejected' => 'Ditolak',
                    ];
                    $statusLabel = $statusLabels[$loan->status] ?? ucfirst($loan->status);
                    $statusClass = 'status-' . $loan->status;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="nowrap">
                        {{ $loan->created_at->format('d/m/Y') }}<br>
                        <span class="text-muted">{{ $loan->created_at->format('H:i') }} WIB</span>
                    </td>
                    <td>
                        <strong>{{ $loan->user->name ?? 'N/A' }}</strong><br>
                        <span class="text-muted">{{ $loan->user->email ?? 'N/A' }}</span>
                    </td>
                    <td class="text-center nowrap">{{ $loan->rule->tenor_months ?? 0 }} bln</td>
                    <td class="text-right nowrap">Rp{{ number_format($loan->principal_amount, 0, ',', '.') }}</td>
                    <td class="text-right nowrap">Rp{{ number_format($loan->total_deduction, 0, ',', '.') }}</td>
                    <td class="text-right nowrap"><strong>Rp{{ number_format($loan->net_disbursement, 0, ',', '.') }}</strong></td>
                    <td class="text-center">
                        <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 18px; color: #64748b;">
                        Belum ada data pengajuan pinjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($loans->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">Total Keseluruhan</td>
                    <td class="text-right nowrap">Rp{{ number_format($totalPrincipal, 0, ',', '.') }}</td>
                    <td class="text-right nowrap">Rp{{ number_format($totalDeduction, 0, ',', '.') }}</td>
                    <td class="text-right nowrap" style="color: #047857;">Rp{{ number_format($totalDisbursement, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $activeCount }} aktif</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <table class="signature-table">
        <tr>
            <td class="signature-note">
                * Laporan ini dihasilkan secara otomatis dari sistem informasi Koperasi Sarasehan dan sah digunakan untuk keperluan administrasi internal serta Rapat Anggota Tahunan (RAT).
            </td>
            <td class="signature-box">
                Mengetahui,<br>
                Pengurus Koperasi Sarasehan
                <div class="signature-space"></div>
                <span class="signature-line">{{ $printedBy }}</span>
            </td>
        </tr>
    </table>
</body>
</html>
