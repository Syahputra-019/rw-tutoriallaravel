<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contoh Pagination</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .pagination {
            font-size: 14px;
            margin-top: 10px;
        }

        form {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <h1>Berita</h1>

    {{-- Fitur pencarian --}}
    <form action="{{ route('beritas.index') }}" method="GET" class='mb-5'>
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari berita...">
        <button type="submit">Cari</button>
    </form>


    {{-- Tabel berita --}}
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Isi</th>
                <th>Tanggal Berita</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($beritas as $berita)
                <tr>
                    <td>{{ $berita->judul }}</td>
                    <td>{{ $berita->isi }}</td>
                    <td>{{ $berita->tanggal_berita }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- pagination links --}}
    <div class="pagination">
        {{ $beritas->links() }}
    </div>

    {{-- tombol logout --}}
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</body>

</html>
