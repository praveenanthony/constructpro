<!DOCTYPE html>
<html>

<head>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }
    </style>
</head>

<body>

    <h2>Project Report</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Project</th>
                <th>Client Name</th>
                <th>Activity</th>
                <th>Estimated Price</th>
                <th>Actual Price</th>
                <th>Progress (%)</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($expenses as $expense)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $expense->project->project_name ?? 'N/A' }}</td>
                <td>
                    {{
                    optional($expense->project->client)->f_name
                    ? optional($expense->project->client)->f_name . ' ' . optional($expense->project->client)->l_name
                    : 'N/A'
                    }}
                </td>
                <td>{{ $expense->activity }}</td>
                <td>{{ number_format($expense->price, 2) }}</td>
                <td>{{ number_format($expense->actual_price, 2) }}</td>
                <td>{{ $expense->progress }}%</td>
            </tr>
            @endforeach
        </tbody>

    </table>

</body>

</html>