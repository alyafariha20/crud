<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <a href="{{ route('students.index') }}">Kembali</a>

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')
        <p>
            <label>NIM:</label><br>
            <input type="text" name="nim" value="{{ $student->nim }}">
        </p>
        <p>
            <label>Nama:</label><br>
            <input type="text" name="name" value="{{ $student->name }}">
        </p>
        <p>
            <label>Email:</label><br>
            <input type="text" name="email" value="{{ $student->email }}">
        </p>
        <button type="submit">Update</button>
    </form>
</body>
</html>