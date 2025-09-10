<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Karyawan</title>
</head>

<body>
    <h3>Data karyawan</h3>

    <p>
        <a href="/karyawan/tambah"> + Tambah karyawan baru</a>
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($karyawan as $k)
                <tr>
                    <td>{{ $k->karyawan_id }}</td>
                    <td>{{ $k->karyawan_nama }}</td>
                    <td>{{ $k->karyawan_alamat }}</td>
                    <td>
                        <a href="/karyawan/edit/{{ $k->karyawan_id }}">edit</a>
                        |
                        <a href="/karyawan/hapus/{{ $k->karyawan_id }}">hapus</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
