<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Create Employee</h1>
            <a href="{{ route('employees.index') }}" class="back-link">← Back to Employees</a>
        </div>

        <fieldset>
            <legend>New Employee Details</legend>
            
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf
                
                <input type="text" name="firstname" placeholder="First Name" required>
                <input type="text" name="secondname" placeholder="Second Name" required>
                <input type="text" name="employeeno" placeholder="Employee Number" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="department" placeholder="Department" required>
                
                <button type="submit" class="btn btn-primary">Save Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </fieldset>
    </div>
</body>
</html>