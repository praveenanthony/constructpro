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
                <th>Project Name</th>
                <th>Client</th>
                <th>Type</th>
                <th>Start Date</th>
                <th>Finish Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $project)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $project->project_name }}</td>
                <td>{{ $project->client->f_name . ' '. $project->client->l_name  }}</td>
                <td>{{ $project->project_type }}</td>
                <td>{{ $project->start_date }}</td>
                <td>{{ $project->finish_date }}</td>
                <td>{{ $project->status }}</td>
            </tr>
            @endforeach
        </tbody>

    </table>

</body>

</html>