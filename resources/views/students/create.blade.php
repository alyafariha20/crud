<!DOCTYPE html>
<html>
<head>
    <title>Tambah Student</title>
</head>
<body>
    <h1>Tambah Student</h1>
    <a href="{{ route('students.index') }}">Kembali</a>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <p>
            <label>NIM:</label><br>
            <input type="text" name="nim">
        </p>
        <p>
            <label>Nama:</label><br>
            <input type="text" name="name">
        </p>
        <p>
            <label>Email:</label><br>
            <input type="text" name="email">
        </p>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>