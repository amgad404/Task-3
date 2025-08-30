<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subjects</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f9fafb;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        thead {
            background: #16a34a;
            color: #fff;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        tr:hover {
            background: #f3f4f6;
        }
        
        .button {
            display: inline-block;
            padding: 8px 14px;
            margin: 2px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background-color: #e74c3c; /* red */
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .button:hover {
            background-color: #c0392b; /* darker red on hover */
        }

        .button:active {
            background-color: #a93226; /* pressed effect */
        }

    </style>
</head>
<body>
    <h1>Subjects</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Level</th>
                <th>Chapters Count</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjects as $subject)
                <tr>
                    <td>{{ $subject->id }}</td>
                    <td>{{ $subject->name }}</td>
                    <td>{{ $subject->level }}</td>
                    <td>{{ $subject->chapters_count }}</td>
                    <td>{{ $subject->created_at }}</td>
                    <td>{{ $subject->updated_at }}</td>
                    <td>
                        <a href="{{ route("subjects.delete", $subject->id) }}" class="button">Delete</a>
                    </td> 
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
