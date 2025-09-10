<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form edit data pegawai</title>
</head>

<body>
    <h2>Form edit data pegawai</h2>

    {{-- ini adalah tombol kembali ke halaman utama --}}
    <p>
        <a href="/pegawai">Kembali</a>
    </p>

    {{-- contoh form edit data pegawai sederhana --}}
    <form action="/pegawai/update/{{ $pegawai->pegawai_id }}" method="post">
        {{ csrf_field() }}
        <table>
            <tr>
                <td><label for="nama">Nama</label></td>
                <td><input type="text" id="nama" name="nama" value="{{ $pegawai->pegawai_nama }}"
                        required="required"></td>
            </tr>
            <tr>
                <td><label for="jabatan">Jabatan</label></td>
                <td><input type="text" id="jabatan" name="jabatan" value="{{ $pegawai->pegawai_jabatan }}"
                        required="required"></td>
            </tr>
            <tr>
                <td><label for="umur">Umur</label></td>
                <td><input type="number" id="umur" name="umur" value="{{ $pegawai->pegawai_umur }}"
                        required="required"></td>
            </tr>
            <tr>
                <td><label for="alamat">Alamat</label></td>
                <td><input type="textarea" id="alamat" name="alamat" value="{{ $pegawai->pegawai_alamat }}"
                        required="required"></td>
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
