<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit data karyawan</title>
</head>

<body>
    <h2>Edit data karyawan</h2>

    {{-- tombol kembali ke halaman karyawan --}}
    <p>
        <a href="/karyawan">Kembali</a>
    </p>

    {{-- form edit karyawan --}}
    <form action="/karyawan/update/{{ $karyawan->karyawan_id }}" method="post">
        {{ csrf_field() }}
        <table>
            <tr>
                <td><label for="nama">Nama</label></td>
                <td><input type="text" name="nama" id="nama" value="{{ $karyawan->karyawan_nama }}" required>
                </td>
            </tr>
            <tr>
                <td><label for="jabatan">Jabatan</label></td>
                <td><input type="text" name="jabatan" id="jabatan" value="{{ $karyawan->karyawan_jabatan }}"
                        required></td>
            </tr>
            <tr>
                <td><label for="umur">Umur</label></td>
                <td><input type="number" name="umur" id="umur" value="{{ $karyawan->karyawan_umur }}" required>
                </td>
            </tr>
            <tr>
                <td><label for="alamat">Alamat</label></td>
                <td>
                    <textarea name="alamat" id="alamat" cols="30" rows="10" required>{{ $karyawan->karyawan_alamat }}</textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;">
                    <input type="submit" value="Simpan Data">
                </td>
            </tr>
        </table>
    </form>
</body>

</html>
