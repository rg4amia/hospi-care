<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
        }
        .header {
            margin-bottom: 24px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 12px;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 4px;
        }
        .muted {
            color: #6b7280;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f9fafb;
        }
        .section {
            margin-top: 18px;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">Ordonnance {{ $prescription->reference }}</p>
        <p class="muted">Patient : {{ $prescription->patient?->first_name }} {{ $prescription->patient?->last_name }}</p>
        <p class="muted">Prescripteur : {{ $prescription->prescriber?->name }}</p>
        <p class="muted">Date : {{ optional($prescription->prescribed_at)->format('d/m/Y H:i') ?? 'N/A' }}</p>
    </div>

    <div class="section">
        <strong>Diagnostic</strong>
        <p>{{ $prescription->diagnosis ?? 'Non renseigné' }}</p>
    </div>

    <div class="section">
        <strong>Médicaments</strong>
        <table>
            <thead>
                <tr>
                    <th>Médicament</th>
                    <th>Dosage</th>
                    <th>Instructions</th>
                    <th>Quantité</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($prescription->items as $item)
                <tr>
                    <td>{{ $item->medication }}</td>
                    <td>{{ $item->dosage ?? '-' }}</td>
                    <td>{{ $item->instructions ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aucun médicament renseigné.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
