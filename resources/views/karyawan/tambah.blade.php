<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah data karyawan</title>
</head>

<body>
    <h2>Tambah data karyawan</h2>

    {{-- tombol kemabli --}}
    <p>
        <a href="/karyawan">Kembali</a>
    </p>

    {{-- form tambah data  --}}
    <form action="/karyawan/store" method="post">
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
                <td><label for="alamat">Alamat</label></td>
                <td>
                    <textarea name="alamat" id="alamat" cols="30" rows="10" required="required"></textarea>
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
