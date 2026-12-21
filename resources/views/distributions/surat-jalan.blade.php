<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan - {{ $distribution->distribution_number }}</title>
    <x-favicon-head />
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 0; padding: 16px; background: #f3f4f6; }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #e5e7eb; overflow-x: auto; }
        .header { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; border-bottom: 2px solid #BE123C; padding-bottom: 16px; margin-bottom: 20px; }
        .brand { font-size: 22px; font-weight: 800; letter-spacing: 1px; color: #BE123C; }
        .table-wrap { width: 100%; overflow-x: auto; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 13px; }
        .meta td { padding: 4px 8px; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 28px; font-size: 13px; min-width: 480px; }
        table.items th, table.items td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; }
        table.items th { background: #f9fafb; font-weight: 700; text-transform: uppercase; font-size: 11px; }
        .signatures { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 40px; text-align: center; font-size: 12px; }
        @media (max-width: 640px) {
            .signatures { grid-template-columns: 1fr; gap: 16px; }
        }
        .sig-box { border-top: 1px solid #111827; padding-top: 6px; margin-top: 56px; }
        .actions { max-width: 820px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 13px; text-decoration: none; }
        .btn-print { background: #BE123C; color: #fff; }
        .btn-pdf { background: #111827; color: #fff; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: none; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="actions no-print">
    <button onclick="window.print()" class="btn btn-print">Cetak Surat Jalan</button>
    <a href="{{ route('distributions.surat-jalan.pdf', $distribution) }}" class="btn btn-pdf">Unduh PDF</a>
</div>

<div class="sheet">
    <div class="header">
        <div>
            <x-brand-logo variant="dark" size="sm" style="height: 34px; width: auto; display: block; margin-bottom: 4px;" />
            <div style="font-size: 12px; color: #6b7280;">Sistem Pengendalian Inventaris &amp; Logistik Event</div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 18px; font-weight: 700;">SURAT JALAN</div>
            <div style="font-size: 13px; font-weight: 600;">{{ $distribution->distribution_number }}</div>
        </div>
    </div>

    <table class="meta">
        <tr>
            <td width="16%"><strong>Event</strong></td>
            <td width="34%">: {{ $distribution->event->name ?? '-' }}</td>
            <td width="18%"><strong>Tanggal Kirim</strong></td>
            <td width="32%">: {{ $distribution->delivery_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Tujuan</strong></td>
            <td>: {{ $distribution->destination }}</td>
            <td><strong>No. Permintaan</strong></td>
            <td>: {{ $distribution->logisticRequest->request_number ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Pengirim</strong></td>
            <td>: {{ $distribution->sender_name ?? 'Admin Gudang' }}</td>
            <td><strong>Petugas Lapangan</strong></td>
            <td>: {{ $distribution->fieldOfficer->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Penerima</strong></td>
            <td>: {{ $distribution->receiver_name ?? '........................' }}</td>
            <td><strong>Status</strong></td>
            <td>: {{ $distribution->status->label() }}</td>
        </tr>
    </table>

    <div class="table-wrap">
    <table class="items">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="18%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="20%">Kategori</th>
                <th width="12%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($distribution->details as $idx => $detail)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $detail->item->code ?? '-' }}</td>
                    <td>{{ $detail->item->name ?? '-' }}</td>
                    <td>{{ $detail->item->category->name ?? '-' }}</td>
                    <td>{{ $detail->allocated_qty }} unit</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    @if($distribution->notes)
        <div style="font-size: 12px; margin-bottom: 24px;"><strong>Catatan:</strong> {{ $distribution->notes }}</div>
    @endif

    <div class="signatures">
        <div>
            <div>Pengirim (Gudang)</div>
            <div class="sig-box">{{ $distribution->sender_name ?? 'Admin Gudang' }}</div>
        </div>
        <div>
            <div>Petugas Lapangan</div>
            <div class="sig-box">{{ $distribution->fieldOfficer->name ?? 'Petugas Lapangan' }}</div>
        </div>
        <div>
            <div>Penerima (Venue)</div>
            <div class="sig-box">{{ $distribution->receiver_name ?? '........................' }}</div>
        </div>
    </div>
</div>
</body>
</html>
