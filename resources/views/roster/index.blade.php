<!DOCTYPE html>
<html>
<head>
    <title>Roster Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
           
    body {
    background: url("{{ asset('image/rijal.jpg') }}") no-repeat center center fixed !important;
    background-size: cover !important;
}

        

        .card-header {
            background: linear-gradient(135deg, #2699306a, rgba(15, 206, 85, 0.51));
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 22px;
        }

        table {
            background: white;
        }

        table thead {
            background: #343a40;
            color: white;
        }

        table tbody tr:hover {
            background: #f1f3f5;
            transition: 0.2s;
        }

        .btn-add {
            background: #033c0c7c;
            border: none;
        }

        .btn-add:hover {
            background: #377f35ab;
        }

        .badge-mapel {
            background: #1e7a2ca3;
            padding: 6px 10px;
            border-radius: 10px;
            color: white;
        }

        .badge-guru {
            background: #09923e94;
            padding: 6px 10px;
            border-radius: 10px;
            color: white;
        }

        .btn-danger {
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- CARD -->
    <div class="card shadow">
        
        <div class="card-header">
            📚 ROSTER KELAS
        </div>

        <div class="card-body">
            

            <a href="/roster/create" class="btn btn-add text-white mb-3">
                + Tambah Data
            </a>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($rosters as $key => $r)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td><b>{{ $r->nama_kelas }}</b></td>
                            <td>{{ $r->hari }}</td>
                            <td>{{ $r->jam }}</td>

                            <td>
                                <span class="badge-mapel">
                                    {{ $r->mata_pelajaran }}
                                </span>
                            </td>

                            <td>
                                <span class="badge-guru">
                                    {{ $r->guru }}
                                </span>
                            </td>

                            <td>
                                <a href="/roster/delete/{{ $r->id }}"
                                   class="btn btn-sm btn-danger">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
</body>
</html>
