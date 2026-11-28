<form action="/student/1" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">Delete Student</button>
</form>