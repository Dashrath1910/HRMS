<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<div class="header">
    <h2>ProWave Technology Pvt Ltd</h2>
    <h3>Employee Report</h3>
    <p>Generated on: {{ now()->format('d M Y H:i') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Emp ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Joining Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $e)
        <tr>
            <td>{{ $e->id }}</td>
            <td>{{ $e->firstname }} {{ $e->lastname }}</td>
            <td>{{ $e->email }}</td>
            <td>{{ $e->mobile_number }}</td>
            <td>{{ $e->department }}</td>
            <td>{{ $e->joining_date?->format('d M Y') }}</td>
            <td>{{ $e->status ? 'Active' : 'Inactive' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
