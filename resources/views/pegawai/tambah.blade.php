<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Data Pegawai</title>
</head>

<body>
    <h2>Tambah Data Pegawai</h2>

    {{-- tombol kembali --}}
    <p>
        <a href="/pegawai">Kembali</a>
    </p>

    {{-- form tambah daa --}}
    <form action="/pegawai/store" method="post">
        {{ csrf_field() }}
        <table>
            <tr>
                <td><label for="nama">Nama</label></td>
                <td><input type="text" name="nama" id="nama" required="required"></td>
            </tr>
            <tr>
                <td><label for="jabatan">Jabatan</label></td>
                <td><input type="text" name="jabatan" id="jabatan" required="required"></td>
            </tr>
            <tr>
                <td><label for="umur">Umur</label></td>
                <td><input type="number" name="umur" id="umur" required="required"></td>
            </tr>
            <tr>
                <td><label for="alamat">Alamat></td>
                <td><input type="textarea" name="alamat" id="alamat" required="required"></td>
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
