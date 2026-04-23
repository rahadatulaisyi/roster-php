<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Jadwal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #d16b7a, #e89aa6);
        }

        .container {
            width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }

        .btn-simpan {
            width: 100%;
            background: #d98ca1;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
        }

        .btn-kembali {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Jadwal</h2>

    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf

        <input type="text" name="kelas" placeholder="Kelas">
        <input type="text" name="hari" placeholder="Hari">
        <input type="text" name="jam" placeholder="Jam">
        <input type="text" name="mapel" placeholder="Mata Pelajaran">
        <input type="text" name="guru" placeholder="Guru">

        <button type="submit" class="btn-simpan">💾 Simpan Data</button>
    </form>

    <!-- Tombol Kembali Laravel -->
    <a href="{{ url()->previous() }}" class="btn-kembali">
        ← Kembali
    </a>

</div>

</body>
</html>