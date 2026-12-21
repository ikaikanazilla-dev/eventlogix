<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #111827; }
        .header { border-bottom: 2px solid #BE123C; padding-bottom: 8px; margin-bottom: 14px; }
        .brand { font-size: 16px; font-weight: bold; color: #BE123C; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 5px 6px; text-align: left; }
        th { background: #f3f4f6; font-weight: bold; text-transform: uppercase; font-size: 9px; }
    </style>
</head>
<body>
<div class="header">
    @php $logoB64 = base64_encode(file_get_contents(public_path('images/brand/logo-icon.svg'))); @endphp
    <div class="brand">
        <img src="data:image/svg+xml;base64,{{ $logoB64 }}" width="18" height="18" style="vertical-align: middle; margin-right: 6px;">
        EVENTLOGIX &mdash; {{ $title }}
    </div>
    <div style="color:#6b7280; font-size: 9px;">Dicetak pada: {{ now()->format('d F Y H:i') }}</div>
</div>
<table>
    <thead>
        <tr>
            @foreach($headings as $h)
                <th>{{ $h }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $row)
            <tr>
                @foreach($row as $cell)
                    <td>{{ $cell }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
