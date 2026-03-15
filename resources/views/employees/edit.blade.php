<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Employee</h1>
            <a href="{{ route('employees.index') }}" class="back-link">← Back to Employees</a>
        </div>

        <fieldset>
            <legend>Update Employee Information</legend>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                @csrf
                @method('PUT')
                
                <input type="text" name="firstname" value="{{ $employee->firstname }}" placeholder="First Name" required>
                <input type="text" name="secondname" value="{{ $employee->secondname }}" placeholder="Second Name" required>
                <input type="text" name="employeeno" value="{{ $employee->employeeno }}" placeholder="Employee Number" required>
                <input type="email" name="email" value="{{ $employee->email }}" placeholder="Email" required>
                <input type="text" name="department" value="{{ $employee->department }}" placeholder="Department" required>
                
                <button type="submit" class="btn btn-primary">Update Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </fieldset>
    </div>
</body>
</html>