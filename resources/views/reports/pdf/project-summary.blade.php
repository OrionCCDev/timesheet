<!DOCTYPE html>
<html>
<head>
    <title>Project Summary Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Project Summary Report</h2>
        <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
        @if(isset($filters['date_from']) || isset($filters['date_to']))
        <p>Period: {{ $filters['date_from'] ?? 'All' }} to {{ $filters['date_to'] ?? 'All' }}</p>
        @endif
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Project Code</th>
                <th>Project Name</th>
                <th>Status</th>
                <th>Total Entries</th>
                <th>Total Hours</th>
                <th>Vehicles Used</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
            <tr>
                <td>{{ $item['project']->project_code }}</td>
                <td>{{ $item['project']->project_name }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item['project']->status)) }}</td>
                <td>{{ $item['total_entries'] }}</td>
                <td>{{ number_format($item['total_hours'], 2) }}</td>
                <td>{{ $item['vehicles_used'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">No data found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Page 1</p>
    </div>
</body>
</html>
