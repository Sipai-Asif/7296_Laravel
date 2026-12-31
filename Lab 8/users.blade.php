<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="container mt-4">
    <h2>User List</h2>
    <table class="table table-bordered">
        @foreach ($users as $user)
            <tr><td>{{ $user->id }}</td><td>{{ $user->name }}</td><td>{{ $user->email }}</td></tr>
        @endforeach
    </table>
    {{ $users->links('pagination::bootstrap-5') }}
</body>
</html>
