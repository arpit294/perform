<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

<h2>Add Employee</h2>

<form action="{{ route('employees.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Employee Name"
           value="{{ old('name') }}">
    @error('name') <p>{{ $message }}</p> @enderror
    <br><br>

    <input type="email" name="email" placeholder="Email"
           value="{{ old('email') }}">
    @error('email') <p>{{ $message }}</p> @enderror
    <br><br>

    <input type="text" name="phone" placeholder="Phone"
           value="{{ old('phone') }}">
    @error('phone') <p>{{ $message }}</p> @enderror
    <br><br>

    <input type="text" name="designation" placeholder="Designation"
           value="{{ old('designation') }}">
    @error('designation') <p>{{ $message }}</p> @enderror
    <br><br>

    <button type="submit">Save Employee</button>
</form>

<a href="{{ route('employees.index') }}">Back</a>

</body>
</html>
