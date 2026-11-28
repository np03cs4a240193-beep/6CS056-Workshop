
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

    <h1>Students</h1>

    <a href="/student/create">Create Student</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        @foreach ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>
                    <a href="/student/{{ $student->id }}">View</a>
                    <a href="/student/{{ $student->id }}/edit">Edit</a>
                    <form action="/student/{{ $student->id }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>
</form>
                </td>
            </tr>
        @endforeach

    </table>

</body>
</html>
