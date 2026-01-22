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
                <th>Payment Date</th>
                <th>Member Name</th>
                <th>Loan ID</th>
                <th>Amount (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($repayments as $repayment)
                <tr>
                    <td>{{ $repayment->payment_date }}</td>
                    <td>{{ $repayment->loan->member->full_name ?? 'N/A' }}</td>
                    <td>{{ $repayment->loan_id }}</td>
                    <td>{{ number_format($repayment->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No repayments found for the selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
