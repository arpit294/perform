<!DOCTYPE html>
<html>

<head>
    <title>Edit Employee</title>
</head>

<body>

    <h2>Edit Employee</h2>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">

        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $employee->name) }}">
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <input type="email" name="email" value="{{ old('email', $employee->email) }}">
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}">
        @error('phone')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <input type="text" name="designation" value="{{ old('designation', $employee->designation) }}">
        @error('designation')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Update Employee</button>
    </form>

    <a href="{{ route('employees.index') }}">Back</a>

</body>

</html>
