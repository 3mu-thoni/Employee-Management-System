<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>
</head>
<body>
    <h2>Student List</h2>
    <ul>
        @foreach($students as $student)
        <li>{{$student}}</li>
        @endforeach
    </ul>
</body>
</html>