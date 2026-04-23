<!DOCTYPE html>
<html>
<head>
    <title>Tambah Roster</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-image: url('poto.jfif');
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 450px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .card-header{
            background: white;
            border-bottom: none;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            padding-top: 25px;
        }

        .form-control{
            border-radius: 10px;
            padding: 10px;
        }

        .btn-custom{
            background: #b0ee9cc5;
            color: white;
            border-radius: 10px;
            padding: 10px;
            width: 100%;
        }

        .btn-custom:hover{
            background: #9cf1a264;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="card-header">
        ➕ Tambah Data Roster
    </div>

    <div class="card-body p-4">

        <form action="/roster/store" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X RPL 1">
            </div>

            <div class="mb-3">
                <label class="form-label">Hari</label>
                <input type="text" name="hari" class="form-control" placeholder="Contoh: Senin">
            </div>

            <div class="mb-3">
                <label class="form-label">Jam</label>
                <input type="text" name="jam" class="form-control" placeholder="07:00 - 08:30">
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control" placeholder="Matematika">
            </div>

            <div class="mb-3">
                <label class="form-label">Guru</label>
                <input type="text" name="guru" class="form-control" placeholder="Pak Budi">
            </div>

            <button type="submit" class="btn btn-custom">
                💾 Simpan Data
            </button>
            <button onclick="history.back()">← Kembali
            </button>
</a>

<form action="..." method="POST">

        </form>

    </div>
</div>

</body>
</html>