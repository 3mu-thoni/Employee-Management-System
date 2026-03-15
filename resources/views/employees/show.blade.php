<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Employee</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Employee Details</h1>
            <a href="{{ route('employees.index') }}" class="back-link">← Back to Employees</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>First Name</strong></td>
                    <td>{{ $employee->firstname }}</td>
                </tr>
                <tr>
                    <td><strong>Second Name</strong></td>
                    <td>{{ $employee->secondname }}</td>
                </tr>
                <tr>
                    <td><strong>Employee Number</strong></td>
                    <td>{{ $employee->employeeno }}</td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td><a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a></td>
                </tr>
                <tr>
                    <td><strong>Department</strong></td>
                    <td>{{ $employee->department }}</td>
                </tr>
            </tbody>
        </table>

        <div class="header-actions">
            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning">Edit Employee</a>
            <form method="POST" action="{{ route('employees.destroy', $employee->id) }}" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this employee?')">Delete Employee</button>
            </form>
        </div>
    </div>
</body>
</html>