<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Utilization Report</title>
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
        <h2>Vehicle Utilization Report</h2>
        <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
        @if(isset($filters['date_from']) || isset($filters['date_to']))
        <p>Period: {{ $filters['date_from'] ?? 'All' }} to {{ $filters['date_to'] ?? 'All' }}</p>
        @endif
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Vehicle Number</th>
                <th>Type</th>
                <th>Supplier</th>
                <th>Total Entries</th>
                <th>Total Hours</th>
                <th>First Usage</th>
                <th>Last Usage</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
            <tr>
                <td>{{ $item['vehicle']->vehicle_number }}</td>
                <td>{{ ucfirst($item['vehicle']->vehicle_type) }}</td>
                <td>{{ $item['vehicle']->supplier->name }}</td>
                <td>{{ $item['total_entries'] }}</td>
                <td>{{ number_format($item['total_hours'], 2) }}</td>
                <td>{{ $item['first_usage'] ? \Carbon\Carbon::parse($item['first_usage'])->format('Y-m-d') : 'N/A' }}</td>
                <td>{{ $item['last_usage'] ? \Carbon\Carbon::parse($item['last_usage'])->format('Y-m-d') : 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">No data found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Page 1</p>
    </div>
</body>
</html>
