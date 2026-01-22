<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>{{ $title }}</h1>

    <table>
        <thead>
            <tr>
                <th>Workstation</th>
                <th>Total Members</th>
                <th>Loan Amount in Period (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($workstationReports as $report)
                <tr>
                    <td>{{ $report->name }}</td>
                    <td>{{ $report->total_members }}</td>
                    <td>{{ number_format($report->total_loan_amount ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center;">No data available for the selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
