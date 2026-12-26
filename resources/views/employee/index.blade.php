<!DOCTYPE html>
<html>

<head>
    <title>Employee Management</title>
</head>

<body>
    <h1>Welcome {{ auth()->user()->name }}</h1>
    <p>You are successfully logged in!</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    <h2>Employee Management</h2>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('employees.create') }}">Add Employee</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Designation</th>
            <th>Action</th>
        </tr>

        @foreach ($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->phone }}</td>
                <td>{{ $employee->designation }}</td>
                <td>
                    <a href="{{ route('employees.edit', $employee->id) }}">
                        Edit
                    </a>

                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

</body>

</html>
