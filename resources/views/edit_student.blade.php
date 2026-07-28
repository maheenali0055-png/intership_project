<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student Details</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/students/update/'.$student->id) }}" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="name" value="{{ $student->name }}"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ $student->email }}"><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="{{ $student->phone }}"><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="{{ $student->course }}"><br><br>

        <button type="submit">Update Record</button>
    </form>

    <br>
    <a href="{{ url('/students') }}">Back to Students List</a>
</body>
</html>