<!DOCTYPE html>
<html>
<head>
    <title>Attendance History</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        h2, h3 { text-align: center; margin: 0; padding: 5px 0; }
    </style>
</head>
<body>
    <h2>Attendance History</h2>
    <h3>Teacher Name: {{ $teacher->first_name ?? 'N/A' }} {{ $teacher->last_name ?? '' }}</h3>
    <h4>Date Range: {{ $from_date ?? 'All' }} to {{ $to_date ?? 'All' }}</h4>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Latitude</th>
                <th>Longitude</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $att)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($att->marked_at)->format('d M Y') }}</td>
                    <td>{{ strtoupper($att->status) }}</td>
                    <td>{{ $att->latitude }}</td>
                    <td>{{ $att->longitude }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
