<!DOCTYPE html>
<html>
<head>
    <title>Inventory Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .type-in { color: green; font-weight: bold; }
        .type-out { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ELITE TRACK - INVENTORY SYSTEM</h1>
        <p>Heavy Equipment Spare Parts Management Report</p>
        <p>Date: {{ $date }} | Exported By: {{ $operator }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Part Number</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Qty</th>
                <th>Operator</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->item->part_number }}</td>
                <td>{{ $log->item->name }}</td>
                <td class="{{ $log->type == 'in' ? 'type-in' : 'type-out' }}">{{ strtoupper($log->type) }}</td>
                <td>{{ $log->quantity }}</td>
                <td>{{ $log->user->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>