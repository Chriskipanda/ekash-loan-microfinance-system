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
                <th>Disbursal Date</th>
                <th>Member Name</th>
                <th>Workstation</th>
                <th>Principal Amount (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->start_date }}</td>
                    <td>{{ $loan->member->full_name ?? 'N/A' }}</td>
                    <td>{{ $loan->member->workstation->name ?? 'N/A' }}</td>
                    <td>{{ number_format($loan->principal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No loans were disbursed in the selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
