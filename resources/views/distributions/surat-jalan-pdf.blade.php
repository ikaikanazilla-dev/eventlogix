<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan - {{ $distribution->distribution_number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #111827; font-size: 12px; }
        .header { border-bottom: 2px solid #BE123C; padding-bottom: 12px; margin-bottom: 16px; }
        .brand { font-size: 18px; font-weight: bold; color: #BE123C; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.meta td { padding: 3px 6px; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        table.items th, table.items td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        table.items th { background: #f3f4f6; font-size: 11px; text-transform: uppercase; }
        table.sig { width: 100%; margin-top: 36px; text-align: center; }
        table.sig td { width: 33%; padding-top: 48px; }
    </style>
</head>
<body>
<div class="header">
    @php $logoB64 = base64_encode(file_get_contents(public_path('images/brand/logo-icon.svg'))); @endphp
    <div class="brand">
        <img src="data:image/svg+xml;base64,{{ $logoB64 }}" width="20" height="20" style="vertical-align: middle; margin-right: 6px;">
        EVENTLOGIX &mdash; SURAT JALAN ({{ $distribution->distribution_number }})
    </div>
    <div style="color:#6b7280; font-size: 11px;">Sistem Pengendalian Inventaris &amp; Logistik Event</div>
</div>

<table class="meta">
    <tr>
        <td><strong>Event:</strong> {{ $distribution->event->name ?? '-' }}</td>
        <td><strong>Tgl Kirim:</strong> {{ $distribution->delivery_date->format('d F Y') }}</td>
    </tr>
    <tr>
        <td><strong>Tujuan:</strong> {{ $distribution->destination }}</td>
        <td><strong>No. Permintaan:</strong> {{ $distribution->logisticRequest->request_number ?? '-' }}</td>
    </tr>
    <tr>
        <td><strong>Pengirim:</strong> {{ $distribution->sender_name ?? 'Admin Gudang' }}</td>
        <td><strong>Petugas:</strong> {{ $distribution->fieldOfficer->name ?? '-' }}</td>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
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

<table class="sig">
    <tr>
        <td>____________________<br>{{ $distribution->sender_name ?? 'Pengirim' }}</td>
        <td>____________________<br>{{ $distribution->fieldOfficer->name ?? 'Petugas Lapangan' }}</td>
        <td>____________________<br>{{ $distribution->receiver_name ?? 'Penerima' }}</td>
    </tr>
</table>
</body>
</html>
