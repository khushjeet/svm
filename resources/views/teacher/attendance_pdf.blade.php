<!DOCTYPE html>
<html>
<head>
    <title>Attendance History</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
    <h2>Attendance History</h2>
    <h3 class="text-center mb-4">Teacher: {{ Auth::user()->name }}</h3>
<h3 class="text-center mb-4">
    Date Range: {{ $from_date ?? 'All' }} to {{ $to_date ?? 'All' }}
</h3>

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
            @foreach($attendances as $att)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($att->marked_at)->format('d M Y') }}</td>
                    <td>{{ strtoupper($att->status) }}</td>
                    <td>{{ $att->latitude }}</td>
                    <td>{{ $att->longitude }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
